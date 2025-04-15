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
            'type' => 'service_account',
            'project_id' => 'shoorapp-61239',
            'private_key_id' => 'a1d3c4795667d481cfaa0ae4dd07bb0d2cec0fee',
            'private_key' => "-----BEGIN PRIVATE KEY-----\nMIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQCvA8KAUYdvAH0N\ngWQeIrinSQm0ixv4aQOb0/PgY/7106hZjeMUz6NPPFutGP64WLB7jpZ4nsXHaOWe\npLE9mac8KJ7W93SqhsHt6SObkffuxMHu0gh2Kd2O6+/rLjlENsi6dA9uIwv7LtAt\n25MkdJbUh0Y1uPy7yC5Z/g9ULn02Xcjc+dPnbxO6Ql+ZrD/3YwL2bRXvaVtIf5fU\nlu1GVslR2dMY6IsnIXrK3NDxcdgWXaxr9jB/a/GG3d1E2RuEjem6+qw3QSBOhAbv\nqYis+vevswwO82RGESak38d9EItqWeE+F3OLKOsSVcZd4TtUh+iqtlQsS30b+Wo8\nInsaivmhAgMBAAECggEAD2jHFgm3oTYbjJYdJMsdU3tKi7co0Asc+nojsZjUULwh\nSTtFKGasxBP2JWw7Nyt15HcWOAoQs2FAwGJTSa9u6kzQSXCRuNbzGbmqfS7Rs9fm\nlFqxTIgcnhIXdm9EMwWY0FPaLPIQgr3pLfR0hOPwCMfdTmsac4UpUZqdKmYKd8AO\nVRUwbMSskkvwgT7kzXF8tpLq+GKrF10xz3FBkPpAct1ZtUKlRBdQEMHKXRlbd411\nclVndzOslHpeIqZRtfOz6a9pPIOAv3VNF/8Cdoxnv8DAaolB6VTTQpholI0H6nAN\n5QgUqCzTIHL74O7Lpy55R1bwqIQsJqA23Tj/znYVMQKBgQDfPbgWf2A8+EaUBIiW\nCZpTu/M6dpnrQizYN7poqQQgRiH+uhMucygMe9QhWfXesuyREOQe8hxvUhiJoYWR\n+demXLiyqfXl7LMKX9ZEkQGRx+oJ4+nxMgavpskfdVE07xgcCg7zcm/1FHSWZJRc\nJ8ilQWPchH19ogD9ODSofgX/CQKBgQDIsl3EdmUMVJPpQT+oAZSMT2CfWrPBKvID\nTBz95kG6IeYOISCmMe+CHWU0bUtCB6RN/0BwfUytzLERnxG6LTRVbg9EvmJ/S2YE\n4NUCW2aI+vv87mozr+iWc4FhgIQ2EBI6oomj1S1GGojrNgSQNInqY6UNyk5tu9CW\nCLcm6y8z2QKBgGaxubF/vwHNJIqK21pJ6JiEaYuHa57xvjdoy3PB7If8Oz820gQY\nLWAwxpDhFV3w6SqCnq4tqi77kRYfG5bfW/jHxp9J2DiA/ovTMnowSoyJbnxGQCQY\nY0MCcprqGQVEx85+QgpzplUTp95XPnh2RLLgtdOHj0Lv94yFApRQBOohAoGATjiu\nsS7P7YFdcNEchVewVQtvBkzsuIILd1uIBTFkNq6VorYoqn3V8qmQU2GxrleaI0g0\nDmPXqfmYndyYpS6PMijGTK3DaAe0CHy0qMmE6iigZBFsVR7fkRwNtjnHzeZvpGjL\nKo6gqa0X5kzUdHv1sOQLZZeO/9fu0TsuXz3U1OkCgYEAo5OMrdeumGdSzzpyq4DP\nty92CCKNOw3OQxkjQPV/gWVP5UilxZJsgciKwFSJ1MEnlhyfbyMH3K9wI+lsyvXT\n2c0Pf/Nkk+2QXwgXxqUlynvtH330RMBKzvyvW+UmoFq5Hc7go+tvGL6mbn8W0+A7\nFXZxzR+HhIZPUO6AKaRj3+U=\n-----END PRIVATE KEY-----\n",
            'client_email' => 'firebase-adminsdk-x7jba@shoorapp-61239.iam.gserviceaccount.com',
            'client_id' => '115097136202090652500',
            'auth_uri' => 'https://accounts.google.com/o/oauth2/auth',
            'token_uri' => 'https://oauth2.googleapis.com/token',
            'auth_provider_x509_cert_url' => 'https://www.googleapis.com/oauth2/v1/certs',
            'client_x509_cert_url' => 'https://www.googleapis.com/robot/v1/metadata/x509/firebase-adminsdk-x7jba%40shoorapp-61239.iam.gserviceaccount.com',
            'universe_domain' => 'googleapis.com',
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
