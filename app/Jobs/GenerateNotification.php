<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\FirebaseConfigService;
use App\Services\NotificationService;
use Exception;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Class GenerateNotification
 *
 * This job handles the creation of notifications and sending push notifications via Firebase.
 * It creates a database notification record and optionally sends a push notification to the user's device.
 *
 * @package App\Jobs
 */
class GenerateNotification implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * The user ID to send the notification to. Null for admin notifications.
     *
     * @var int|null
     */
    private ?int $userId;

    /**
     * The notification title.
     *
     * @var string
     */
    private string $title;

    /**
     * The notification description/body.
     *
     * @var string
     */
    private string $description;

    /**
     * Firebase configuration service instance.
     *
     * @var FirebaseConfigService
     */
    private FirebaseConfigService $firebaseConfigService;

    /**
     * Notification service instance.
     *
     * @var NotificationService
     */
    private NotificationService $notificationService;

    /**
     * Create a new job instance.
     *
     * @param string $title The notification title
     * @param string $description The notification description/body
     * @param int|null $userId The user ID to send notification to (null for admin notifications)
     */
    public function __construct(string $title, string $description, ?int $userId = null)
    {
        $this->userId = $userId;
        $this->title = $title;
        $this->description = $description;
        $this->firebaseConfigService = app(FirebaseConfigService::class);
        $this->notificationService = app(NotificationService::class);
    }

    /**
     * Execute the job.
     *
     * Creates a notification record in the database and sends a push notification
     * via Firebase if the user has an FCM token and Firebase is enabled.
     *
     * @return void
     */
    public function handle(): void
    {
        $data = [
            'user_id' => $this->userId,
            'title' => $this->title,
            'description' => $this->description,
        ];

        // Create notification record in database using NotificationService
        $this->notificationService->create($data);

        // Send push notification if Firebase is enabled and user has FCM token
        if ($this->userId && $this->firebaseConfigService->isEnabled()) {
            $user = User::query()->find($this->userId);
            if ($user && $user->fcm_token) {
                try {
                    $this->sendPushNotification($user->fcm_token, $data);
                } catch (Exception $e) {
                    Log::error('Push notification failed for user ' . $this->userId . ': ' . $e->getMessage());
                }
            }
        }
    }

    /**
     * Send push notification via Firebase Cloud Messaging.
     *
     * Sends a push notification to the user's device using Firebase FCM API.
     * The notification includes both data and notification payloads for better
     * compatibility across different platforms.
     *
     * @param string $fcmToken The user's FCM token
     * @param array $data The notification data containing title and description
     * @return PromiseInterface|Response|void The HTTP response from Firebase or void if failed
     * @throws ConnectionException When there's a connection error with Firebase API
     */
    public function sendPushNotification($fcmToken, $data)
    {
        try {
            // Check if Firebase is enabled and get configuration
            if ( ! $this->firebaseConfigService->isEnabled()) {
                Log::info('Firebase is disabled, skipping push notification');
                return; // Firebase is disabled, skip sending push notification
            }

            $firebaseConfig = $this->firebaseConfigService->getFCMConfig();
            if ( ! $firebaseConfig) {
                Log::warning('No Firebase configuration available');
                return; // No Firebase configuration available
            }

            // Validate required fields
            $requiredFields = ['project_id', 'client_email', 'token_uri', 'private_key'];
            foreach ($requiredFields as $field) {
                if (empty($firebaseConfig[$field])) {
                    Log::error("Missing required Firebase field: {$field}");
                    return;
                }
            }

            $messageData = [
                'message' => [
                    'token' => $fcmToken,
                    'data' => [
                        'title' => (string) $data['title'],
                        'body' => (string) $data['description'],
                        'click_action' => 'FLUTTER_NOTIFICATION_CLICK',
                    ],
                    'notification' => [
                        'title' => (string) $data['title'],
                        'body' => (string) $data['description'],
                    ],
                    'android' => [
                        'priority' => 'high',
                        'notification' => [
                            'sound' => 'default',
                            'channel_id' => 'default',
                        ],
                    ],
                    'apns' => [
                        'headers' => [
                            'apns-priority' => '10',
                        ],
                        'payload' => [
                            'aps' => [
                                'sound' => 'default',
                                'badge' => 1,
                            ],
                        ],
                    ],
                ],
            ];

            $url = 'https://fcm.googleapis.com/v1/projects/' . $firebaseConfig['project_id'] . '/messages:send';

            // Get access token
            $accessToken = $this->getAccessToken($firebaseConfig);

            $headers = [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ];

            Log::info('Sending Firebase push notification', [
                'user_id' => $this->userId,
                'fcm_token' => mb_substr($fcmToken, 0, 20) . '...',
                'title' => $data['title']
            ]);

            $response = Http::timeout(30)->withHeaders($headers)->post($url, $messageData);

            if ($response->successful()) {
                Log::info('Firebase push notification sent successfully', [
                    'user_id' => $this->userId,
                    'response' => $response->json()
                ]);
                return $response;
            }
            Log::error('Firebase push notification failed', [
                'user_id' => $this->userId,
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            // Handle specific Firebase errors
            $errorBody = $response->json();
            if (isset($errorBody['error']['message'])) {
                Log::error('Firebase error: ' . $errorBody['error']['message']);
            }

        } catch (Exception $exception) {
            Log::error('Firebase push notification exception', [
                'user_id' => $this->userId,
                'error' => $exception->getMessage(),
                'trace' => $exception->getTraceAsString()
            ]);
        }
    }

    /**
     * Generate Firebase access token using JWT authentication.
     *
     * Creates a JWT token using the Firebase service account credentials
     * and exchanges it for an access token that can be used to authenticate
     * with Firebase Cloud Messaging API.
     *
     * @param array $firebaseConfig The Firebase configuration containing credentials
     * @return string The access token for Firebase API authentication
     * @throws ConnectionException When there's a connection error with Google OAuth API
     */
    public function getAccessToken($firebaseConfig): string
    {
        try {
            $jwtToken = [
                'iss' => $firebaseConfig['client_email'],
                'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                'aud' => $firebaseConfig['token_uri'],
                'exp' => time() + 3600,
                'iat' => time(),
            ];

            $jwtHeader = base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
            $jwtPayload = base64_encode(json_encode($jwtToken));
            $unsignedJwt = $jwtHeader . '.' . $jwtPayload;

            // Ensure private key is properly formatted
            $privateKey = $firebaseConfig['private_key'];
            if ( ! str_contains($privateKey, '-----BEGIN PRIVATE KEY-----')) {
                $privateKey = "-----BEGIN PRIVATE KEY-----\n" . $privateKey . "\n-----END PRIVATE KEY-----";
            }

            $signature = '';
            if ( ! openssl_sign($unsignedJwt, $signature, $privateKey, OPENSSL_ALGO_SHA256)) {
                throw new Exception('Failed to sign JWT token');
            }

            $jwt = $unsignedJwt . '.' . base64_encode($signature);

            $response = Http::timeout(30)->asForm()->post($firebaseConfig['token_uri'], [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt,
            ]);

            if ( ! $response->successful()) {
                Log::error('Firebase token request failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                throw new Exception('Failed to get Firebase access token: ' . $response->body());
            }

            $accessToken = $response->json('access_token');
            if ( ! $accessToken) {
                throw new Exception('No access token received from Firebase');
            }

            return $accessToken;
        } catch (Exception $e) {
            Log::error('Firebase access token generation failed: ' . $e->getMessage());
            throw $e;
        }
    }
}
