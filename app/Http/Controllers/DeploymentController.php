<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Log;
use Symfony\Component\Process\Process;

class DeploymentController extends Controller
{
    public function index(Request $request)
    {
        // Verify the secret token
        $githubSecret = env('DEPLOY_SECRET');
        $signature = $request->header('X-Hub-Signature-256');

        if ( ! $this->verifySignature($githubSecret, $signature, $request->getContent())) {
            abort(403, 'Invalid signature');
        }

        // Deployment commands
        $commands = [
            'cd /home/publicc1/public_html',
            'git pull origin master',
            'composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader',
            'php artisan optimize:clear',
            'php artisan config:cache',
            'php artisan route:cache',
            'php artisan view:cache',
            'php artisan optimize',
            'chmod -R 755 storage',
            'chmod -R 755 bootstrap/cache'
        ];

        // Execute commands
        $output = [];
        foreach ($commands as $command) {
            $process = Process::fromShellCommandline($command);
            $process->run();

            if ( ! $process->isSuccessful()) {
                Log::error("Deployment failed: " . $process->getErrorOutput());
                abort(500, "Deployment failed");
            }

            $output[] = $command . "\n" . $process->getOutput();
        }

        return response()->json(['success' => true, 'output' => $output]);
    }

    private function verifySignature($githubSecret, $signature, $payload)
    {
        if ( ! $signature || ! $githubSecret) {
            return false;
        }

        $hash = 'sha256=' . hash_hmac('sha256', $payload, $githubSecret);
        return hash_equals($hash, $signature);
    }
}
