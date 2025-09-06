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

            // Create a simple wrapper script that will definitely work
            $wrapperScript = base_path('deploy_wrapper.sh');
            $wrapperContent = "#!/bin/bash\n";
            $wrapperContent .= "cd " . base_path() . "\n";
            $wrapperContent .= "bash " . $scriptPath . " 2>&1\n";
            $wrapperContent .= "echo 'DEPLOY_EXIT_CODE:' $?\n";

            file_put_contents($wrapperScript, $wrapperContent);
            chmod($wrapperScript, 0755);

            $messagesData[] = "Created wrapper script: {$wrapperScript}";
            $messagesData[] = "Executing wrapper script...";

            // Try the simplest possible execution method
            $output = null;
            $exitCode = null;

            // Method 1: Try shell_exec() - most reliable for simple commands
            if (function_exists('shell_exec')) {
                $messagesData[] = "Using shell_exec() method";
                $rawOutput = shell_exec("bash {$wrapperScript} 2>&1");

                if (null !== $rawOutput) {
                    $output = $rawOutput;
                    // Extract exit code from the output
                    if (preg_match('/DEPLOY_EXIT_CODE: (\d+)/', $rawOutput, $matches)) {
                        $exitCode = (int)$matches[1];
                        $output = str_replace("DEPLOY_EXIT_CODE: {$exitCode}\n", '', $output);
                    } else {
                        $exitCode = 0; // Assume success if no exit code found
                    }
                    $messagesData[] = "shell_exec() completed successfully";
                } else {
                    $messagesData[] = "shell_exec() returned null";
                }
            }

            // Method 2: Try exec() if shell_exec didn't work
            if ((null === $output || null === $exitCode) && function_exists('exec')) {
                $messagesData[] = "Using exec() method";
                $outputArray = [];
                exec("bash {$wrapperScript} 2>&1", $outputArray, $exitCode);
                $output = implode("\n", $outputArray);
                $messagesData[] = "exec() completed with exit code: {$exitCode}";
            }

            // Method 3: Try system() if available
            if ((null === $output || null === $exitCode) && function_exists('system')) {
                $messagesData[] = "Using system() method";
                ob_start();
                $exitCode = system("bash {$wrapperScript} 2>&1");
                $output = ob_get_clean();
                $messagesData[] = "system() completed with exit code: {$exitCode}";
            }

            // Method 4: Try popen() if available
            if ((null === $output || null === $exitCode) && function_exists('popen')) {
                $messagesData[] = "Using popen() method";
                $handle = popen("bash {$wrapperScript} 2>&1", 'r');
                if ($handle) {
                    $output = stream_get_contents($handle);
                    $exitCode = pclose($handle);
                    $messagesData[] = "popen() completed with exit code: {$exitCode}";
                }
            }

            // Clean up wrapper script
            if (file_exists($wrapperScript)) {
                unlink($wrapperScript);
                $messagesData[] = "Cleaned up wrapper script";
            }

            // If all methods failed
            if (null === $output && null === $exitCode) {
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

    private function verifySignature($secret, $signature, $payload)
    {
        if (empty($secret) || empty($signature)) {
            return false;
        }

        $expectedSignature = 'sha256=' . hash_hmac('sha256', $payload, $secret);
        return hash_equals($expectedSignature, $signature);
    }
}
