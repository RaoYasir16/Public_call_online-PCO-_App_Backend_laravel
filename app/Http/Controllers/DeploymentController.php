<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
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

            // Try different methods to execute the script
            $output = null;
            $exitCode = null;

            // Method 1: Try Laravel Process (Laravel 10+)
            if (class_exists('Illuminate\Support\Facades\Process')) {
                try {
                    $messagesData[] = "Using Laravel Process method";
                    $result = Process::path(base_path())->run('bash ' . $scriptPath);
                    $output = $result->output();
                    $exitCode = $result->exitCode();
                    $messagesData[] = "Process completed with exit code: " . $exitCode;
                } catch (Exception $e) {
                    $messagesData[] = "Laravel Process failed: " . $e->getMessage();
                }
            }

            // Method 2: Try exec() if available and Process didn't work
            if ((null === $output || null === $exitCode) && function_exists('exec')) {
                $messagesData[] = "Using exec() method";
                exec($command, $outputArray, $exitCode);
                $output = implode("\n", $outputArray);
            }
            // Method 3: Try system() if available
            elseif ((null === $output || null === $exitCode) && function_exists('system')) {
                $messagesData[] = "Using system() method";
                ob_start();
                $exitCode = system($command);
                $output = ob_get_clean();
            }
            // Method 4: Try popen() if available
            elseif ((null === $output || null === $exitCode) && function_exists('popen')) {
                $messagesData[] = "Using popen() method";
                $handle = popen($command, 'r');
                if ($handle) {
                    $output = stream_get_contents($handle);
                    $exitCode = pclose($handle);
                }
            }
            // Method 5: Try proc_open() if available
            elseif ((null === $output || null === $exitCode) && function_exists('proc_open')) {
                $messagesData[] = "Using proc_open() method";
                $descriptorspec = [
                    0 => ["pipe", "r"],  // stdin
                    1 => ["pipe", "w"],  // stdout
                    2 => ["pipe", "w"]   // stderr
                ];

                $process = proc_open($command, $descriptorspec, $pipes);
                if (is_resource($process)) {
                    fclose($pipes[0]);
                    $output = stream_get_contents($pipes[1]);
                    fclose($pipes[1]);
                    fclose($pipes[2]);
                    $exitCode = proc_close($process);
                }
            }

            // If all methods failed
            if ((null === $output || null === $exitCode)) {
                throw new Exception("No suitable method available to execute shell commands. All execution methods failed or are disabled.");
            }

            $messagesData[] = "Script output: " . ($output ?: 'No output');
            $messagesData[] = "Exit code: " . ($exitCode ?? 'Unknown');

            // Check if the command actually ran
            if (null === $output && null === $exitCode) {
                throw new Exception("Failed to execute deployment script. All execution methods failed.");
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
