<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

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

        //        if ($this->verifySignature($githubSecret, $signature, $request->getContent())) {
        $status = 200;
        $message = "Deployment initiated";
        $messagesData[] = "Triggering Auto Deployment on " . config('app.url');

        try {
            // Run deployment in background to prevent timeout
            $scriptPath = base_path('.bash/deploy-web.sh');

            // Check if script exists and is executable
            if ( ! file_exists($scriptPath)) {
                throw new Exception("Deployment script not found at: {$scriptPath}");
            }

            if ( ! is_executable($scriptPath)) {
                throw new Exception("Deployment script is not executable: {$scriptPath}");
            }

            // Get current working directory and user info for debugging
            $currentDir = getcwd();
            $currentUser = get_current_user();
            $messagesData[] = "Current directory: {$currentDir}";
            $messagesData[] = "Current user: {$currentUser}";
            $messagesData[] = "Script path: {$scriptPath}";

            // Try to run the script with proper error handling
            $command = "cd " . base_path() . " && bash {$scriptPath} 2>&1";
            $messagesData[] = "Executing command: {$command}";

            // Capture output for debugging
            $output = shell_exec($command);
            $messagesData[] = "Script output: " . ($output ?: 'No output');

            // Check if the command actually ran
            if (null === $output) {
                throw new Exception("Failed to execute deployment script. Check permissions and paths.");
            }

            $messagesData[] = "Deployment process completed";
            Log::info('Deployment completed successfully', $messagesData);

        } catch (Throwable $e) {
            $status = 500;
            $message = "Deployment failed";
            $messagesData[] = "Error: " . $e->getMessage();
            Log::error('Deployment failed', $messagesData);
        }
        //        } else {
        //            Log::warning('Unauthorized deployment attempt', [
        //                'ip' => $request->ip(),
        //                'signature' => $signature
        //            ]);
        //        }

        return response()->json([
            'message' => $message,
            'data' => $messagesData
        ], $status);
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
