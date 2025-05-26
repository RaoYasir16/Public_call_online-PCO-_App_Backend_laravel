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
            "private_key_id" => "ce5e42fd3ef64292fa54db93bbf0ac444c3879b0",
            "private_key" => "-----BEGIN PRIVATE KEY-----\nMIIEvgIBADANBgkqhkiG9w0BAQEFAASCBKgwggSkAgEAAoIBAQC0dN6z9PIfIXpY\n51CGBCqxUbc1N8OF6yVtcBIc8DhCnKHnwzvqJGuvzlxPUBoRY3jc5yJRDS2skPoq\nEizm7dfL1uC9J/dnrzYxg8A12EsclQn6zt34LPMQbgr8xeYyB3Jl5RAIrmmKHj9o\nOkbEMrW8zmwVGuJiPlJP1Wh5E5V3fdp47NF3EfN6p69bnkhcGZ/Du1D5C8DwSSlC\nEyhs4nuOTU9trOcYBA5QEPE8Mfmk+cOret3vDuDx/4M5gzG6qe+QRFYykOuZkISh\nCuNXuJx+5rZBaWJgQbPYpna8kAz3lAzOq8dgSkuDawVGjsu9wY8KzME2MzhEzc2X\nu1/8yck5AgMBAAECggEAUPiRxyC1FZfhfIvKW1/6Qhc/BC+R2YDCCgF79yUosWbz\n1PkK5MxTz45iaCoykDPYkxJZGRI3ONPSlFcUc8gsCKhRrj6FKi55vCz4bZCwX1JW\nqIXzHn0Y0Xn3DyXDXRZvU9483BBaheF9pQhlIXr5hg7/e1bVVqzNJUpGNvG9IuCC\nV+XzsBQkIRzdZ9OeSHvLNmNjgixN62BE+gYsghdNFSunc9/g6bOpd9P/syhWbyh7\nXknZ4zdcWucmra5Dpkhh9RKAYFsJXn2Uby3emy7+vhskNNl35HBB2+MTjFn6TyTg\nGEejsIOxpiS2k3oAoRBug0Tz0PloT0P7Pe1YYDylkwKBgQDcq6Qe9qiC+ZQB4l7/\nnvKUObcwSg4NpM4ITCBgkLXPCw2hS3MVD8aef7edPXlWM5dEPNUCG1F/M1emS0uJ\nMLIw0KdPk5jz49+s/s3MhwwZP+N5Y77NHdYc6eFsxc+30kRCih54XUz5+M9JCpiw\nZ0rqe8uYqX8FLyXOj2baBfESVwKBgQDRWQcCPE0TL+blZX58S/Hccd/uTLK8aqz6\nYkQWAwvmeXvAeMGYG+sSbwwVXIuJ23ivBNAAMsa0cN8aedeOCNINY/qiAN0GvDvE\nKnXnSWN8m3ZbeqObl/N59ZdPJuSPM7n6elHgRXLiutRigjx9hLloz4RyOJa/BUUU\nSbeEEw1m7wKBgD3dLLy1f9aAK5s/oExffjhJ2e6CxF/U1SIEXYtU5nNt8NtIMLI1\n4wPqYEqHwm2FNyIdP8ZAbF+RwD/RmhKTAVGoHU+03Et7leiE4qM1NRIbFCWi7gnJ\nFI60jssUxcAOBa7108cAuSTXOR2MB/RkcN89530b/40vg5TeJQJ4afYvAoGBALFF\n+jFibsH4pkVKlLkcdkp+A2n/eLskeiXsYEtjeQhJhwmNOCJeQcjyUAEmxOKP/rn2\nEUyZsrnJeqMo2edkgLrmFq5onMG/U7zhV8Xq11wFKUx9pV10ZrC3ztEv1guNeccp\nHXwUUxy7qG1ia2a+pWKjlzxBvyUyiTSM1+H3YDnxAoGBAKmXeBpNg5o3YysIo/Ej\nzZVr0rE1Qnk//kQVVuc2rvrrK1zCU3n/1VFtDysxewxmmcyBMZa5xeAF+Q88kj55\nzLOFZZ6g0SklUeL1Z/mw5Hy985VYaPd/hbrm7wQjJnv0M277ZgzqmrJ7STHzF4Mz\nq6fpodwh8erKZ6lJo7a9Ne6n\n-----END PRIVATE KEY-----\n",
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
