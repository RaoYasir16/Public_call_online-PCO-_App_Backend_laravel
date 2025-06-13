<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\User;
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

class GenerateNotification implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    private ?int $userId;

    private string $title;

    private string $description;

    /**
     * Create a new job instance.
     */
    public function __construct(string $title, string $description, ?int $userId = null)
    {
        $this->userId = $userId;
        $this->title = $title;
        $this->description = $description;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $data = [
            'user_id' => $this->userId,
            'title' => $this->title,
            'description' => $this->description,
        ];
        // Update this functionality to services
        Notification::query()->create($data);
        if ($this->userId) {
            $user = User::query()->find($this->userId);
            if ($user && $user->fcm_token) {
                try {
                    $this->sendPushNotification($user->fcm_token, $data);
                } catch (Exception $e) {
                }
            }
        }
    }

    /**
     * @return PromiseInterface|Response|void
     *
     * @throws ConnectionException
     */
    public function sendPushNotification($fcmToken, $data)
    {
        $data = [
            'message' => [
                'token' => $fcmToken,
                'data' => [
                    'title' => (string) $data['title'],
                    'body' => (string) $data['description'],
                ],
                'notification' => [
                    'title' => (string) $data['title'],
                    'body' => (string) $data['description'],
                ],
            ],
        ];

        $key = [
             "type" => "service_account",
            "project_id" => "pco-app-3d42d",
            "private_key_id" => "485d02a8b9a92ee7eab8a23b0fc04a86cea7a6fe",
            "private_key" => "-----BEGIN PRIVATE KEY-----\nMIIEvwIBADANBgkqhkiG9w0BAQEFAASCBKkwggSlAgEAAoIBAQDJ00et2V80U80T\n2VrFFXevFTf5CYUEgf74Xb3zGsQOxaFO88H+w6IjU2LaxosQsDu9JK64e2PuG6ap\n7zCHWN5f2cf8+5BJVcxttQ+x0XbnxTdDvCEQFuFS0l5vIvtE8+GZ0svESKhJpSdC\nPvvQk7BdpjNvEHNwPWRNC5zbafQRctQQsNqyE0+SRFFSmDiA0yK0pgLXiJsFj8xr\n4yUHUR7iuKrVDBjFRawn3CQzUvCu6LT8IOOZ2aZFVEhOeYXpuERz87zd5Oi7ofAR\n/aNtV5P6apQtgRZKj4wb4ojtRm3Ta1IZYFza0P+wufK4nnOyLHG2SL/TSqqZ09RS\n30AhBUd5AgMBAAECggEALZdlP0/10jfGAWBdwVyemzXzXXX5jvGgu9FNSf/3XxDk\n5hVpctgVpd493AbyvjPZYtpI/9Kb2dt0NDocn86C+WsUYsEfMHnJwtSedYBIWIXz\n/ICghWZtwwxTmc5wrXxcL6fvMOlq3qwIqM3ai5z5P8Z+Iu437ZhosoDXj7cpE9GS\nP0qJqJOZuRRU21TePkfeqzYeeC+4hzFJheF5MY/Ju2Y/ehhoQUqlWjkYphz6HD9f\n/cdc7DfUPLql7ViOKxTiUBxzWB19UOFLexZI0HoX8PIaHq99aGMPDk9POvYRLlm2\n6SAiDISIiITgFLCk56pBMJMQR+jQzYgRDM2HRgl/CQKBgQD0fFFSRSDmuUjGo1Pj\n4YpY25kvuI3hZCaaTpDmIUvxDQyNx+grfPJ/oun94e5rNmo/lphRbB9C7RHxk7ph\ntKJzXYvLhmitmY25pKXaIpGvzAeTKMeWFlUwqb8Iun4J3xhNJTzBntegVSanpodY\nVROXcnALVrwi8fJ3166aWv1tJQKBgQDTVJ8DSsyfC99C/2cqAN64T/QuLyuLpNIV\n5lC7OkjfTupx3OOPUqH2bGaWfN8OuyNDzxzP6x+ZYaImuhTJ5ba/N15l933MD1mJ\n7rM4O7jNfBZ34QPATsfMZlSePRVsjMo+UqF0b924vUbnaChRyPZJz26e8O42NEs/\nZfQ8iq4CxQKBgQC1Bbt8y9yRmU0ubs51o5C5PFfPQroi0fHXPScCjlLZd4z9CbB5\nSrmPEgRpTDkpPxAqZwn+96yp9DjeA0D0iTfjbbdNigbFyzVp6GQ5AHGYldxh9Mba\n9Uw8jOL6xoL+MiafMFwtDLyhZYsKhT4fhFbOQxh8/MquoTCj1ZndhlOw1QKBgQCw\nZS7BQbsgenll4+eJkOZWtC4eKrNPQUk2jGMQlGrlMmrQlc6///o+xWav8BUDp8Kc\nxBDJn/llPrBpYOMfTwXGAAJkXDt9i8ZyMnMX2gm8QvpCH+jQqTFudG/nEReD3tSl\nRrWLiiBpJlw7pZ4Z/gNNwr4UHwjG58lzZreBnUP3/QKBgQCgl8FRAaZA8mBWtwc3\n+l9HZuBvILarTSPQVTi+mMyMKxTQXt8lhmiAj6RRPKJU+dTsR1lruGvWQC3wfImN\n2w+gztKUHvvAiNDX+D0R3uDE1nihjbuJ5VZFzVFgTAPbsDJ76xNJRbruMoKZj/kc\npO4Ea0Q7QCyLFO2/c97ot9vpAQ==\n-----END PRIVATE KEY-----\n",
            "client_email" => "firebase-adminsdk-srhhx@pco-app-3d42d.iam.gserviceaccount.com",
            "client_id" => "116845123364975543983",
            "auth_uri" => "https://accounts.google.com/o/oauth2/auth",
            "token_uri" => "https://oauth2.googleapis.com/token",
            "auth_provider_x509_cert_url" => "https://www.googleapis.com/oauth2/v1/certs",
            "client_x509_cert_url" => "https://www.googleapis.com/robot/v1/metadata/x509/firebase-adminsdk-srhhx%40pco-app-3d42d.iam.gserviceaccount.com",
            "universe_domain" => "googleapis.com"
        ];

        if (isset($key['project_id'])) {
            $url = 'https://fcm.googleapis.com/v1/projects/' . $key['project_id'] . '/messages:send';
            $headers = [
                'Authorization' => 'Bearer ' . $this->getAccessToken($key),
                'Content-Type' => 'application/json',
            ];

            try {
                return Http::withHeaders($headers)->post($url, $data);
            } catch (Exception $exception) {
            }
        }
    }

    /**
     * @throws ConnectionException
     */
    public function getAccessToken($key): string
    {
        $jwtToken = [
            'iss' => $key['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'exp' => time() + 3600,
            'iat' => time(),
        ];
        $jwtHeader = base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $jwtPayload = base64_encode(json_encode($jwtToken));
        $unsignedJwt = $jwtHeader . '.' . $jwtPayload;
        openssl_sign($unsignedJwt, $signature, $key['private_key'], OPENSSL_ALGO_SHA256);
        $jwt = $unsignedJwt . '.' . base64_encode($signature);

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]);

        return $response->json('access_token');
    }
}
