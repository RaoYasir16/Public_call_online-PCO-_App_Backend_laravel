<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class DeploymentController extends Controller
{
    public function index(Request $request)
    {
        $messagesData = [];
        $status = 401; // Default unauthorized status
        $message = "Unauthorized access attempt";

        // Verify signature first
        $githubSecret = env('DEPLOY_SECRET');
        $signature = $request->header('X-Hub-Signature-256');

        if ($this->verifySignature($githubSecret, $signature, $request->getContent())) {
            $status = 200;
            $message = "Deployment initiated";
            $messagesData[] = "Triggering Auto Deployment on " . config('app.url');

            try {
                // Run deployment in background to prevent timeout
                $scriptPath = base_path('.bash/deploy.sh');
                $output = shell_exec("nohup bash {$scriptPath} > /dev/null 2>&1 &");

                $messagesData[] = "Deployment process started";
                Log::info('Deployment started successfully', $messagesData);

            } catch (\Throwable $e) {
                $status = 500;
                $message = "Deployment failed";
                $messagesData[] = "Error: " . $e->getMessage();
                Log::error('Deployment failed', $messagesData);
            }
        } else {
            Log::warning('Unauthorized deployment attempt', [
                'ip' => $request->ip(),
                'signature' => $signature
            ]);
        }

        return response()->json([
            'message' => $message,
            'data' => $messagesData
        ], $status);
    }

    private function verifySignature($githubSecret, $signature, $payload)
    {
        if (!$signature || !$githubSecret) {
            return false;
        }

        $hash = 'sha256=' . hash_hmac('sha256', $payload, $githubSecret);
        return hash_equals($hash, $signature);
    }
}
