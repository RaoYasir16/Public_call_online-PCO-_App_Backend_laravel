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
        $status = 200;
        $message = "Deployment initiated";

        $messagesData[] = "=== ULTRA SIMPLE DEPLOYMENT ===";
        $messagesData[] = "Starting deployment at: " . now();

        try {
            // Clear any caches first
            $messagesData[] = "Clearing caches...";
            $cacheClear = shell_exec("cd " . base_path() . " && php artisan cache:clear 2>&1");
            $messagesData[] = "Cache clear output: " . ($cacheClear ?: 'No output');

            // Get the deployment script path
            $scriptPath = base_path('.bash/deploy-web.sh');

            // Check if script exists
            if ( ! file_exists($scriptPath)) {
                throw new Exception("Deployment script not found at: {$scriptPath}");
            }

            $messagesData[] = "Script found: {$scriptPath}";
            $messagesData[] = "Current directory: " . getcwd();
            $messagesData[] = "Current user: " . get_current_user();
            $messagesData[] = "PHP version: " . PHP_VERSION;
            $messagesData[] = "shell_exec available: " . (function_exists('shell_exec') ? 'YES' : 'NO');

            // Try the simplest possible execution - just run the script directly
            $command = "cd " . base_path() . " && bash " . $scriptPath . " 2>&1";
            $messagesData[] = "Executing command: {$command}";

            // Use shell_exec - the simplest method
            $output = shell_exec($command);

            if (null === $output) {
                $messagesData[] = "shell_exec returned null - trying alternative method";

                // Try exec as fallback
                if (function_exists('exec')) {
                    $outputArray = [];
                    exec($command, $outputArray, $exitCode);
                    $output = implode("\n", $outputArray);
                    $messagesData[] = "exec() result: " . $output;
                    $messagesData[] = "exec() exit code: " . $exitCode;
                } else {
                    throw new Exception("Both shell_exec and exec are not available");
                }
            }

            $messagesData[] = "Command executed successfully";
            $messagesData[] = "Output: " . $output;
            $messagesData[] = "Deployment completed at: " . now();

            Log::info('Ultra simple deployment completed', $messagesData);
        } catch (Throwable $e) {
            $status = 500;
            $message = "Deployment failed";
            $messagesData[] = "Error: " . $e->getMessage();
            $messagesData[] = "Error file: " . $e->getFile() . ":" . $e->getLine();
            $messagesData[] = "Error trace: " . $e->getTraceAsString();
            Log::error('Ultra simple deployment failed', $messagesData);
        }

        return response()->json([
            'message' => $message,
            'data' => $messagesData
        ], $status);
    }
}
