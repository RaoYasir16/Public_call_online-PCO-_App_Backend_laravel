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

        $messagesData[] = "Starting simple deployment...";

        try {
            // Get the deployment script path
            $scriptPath = base_path('.bash/deploy-web.sh');

            // Check if script exists
            if ( ! file_exists($scriptPath)) {
                throw new Exception("Deployment script not found at: {$scriptPath}");
            }

            $messagesData[] = "Script found: {$scriptPath}";
            $messagesData[] = "Current directory: " . getcwd();
            $messagesData[] = "Current user: " . get_current_user();

            // Try the simplest possible execution - just run the script directly
            $command = "cd " . base_path() . " && bash " . $scriptPath . " 2>&1";
            $messagesData[] = "Executing command: {$command}";

            // Use shell_exec - the simplest method
            $output = shell_exec($command);

            if (null === $output) {
                throw new Exception("shell_exec returned null - command may have failed");
            }

            $messagesData[] = "Command executed successfully";
            $messagesData[] = "Output: " . $output;
            $messagesData[] = "Deployment completed";

            Log::info('Simple deployment completed', $messagesData);
        } catch (Throwable $e) {
            $status = 500;
            $message = "Deployment failed";
            $messagesData[] = "Error: " . $e->getMessage();
            Log::error('Simple deployment failed', $messagesData);
        }

        return response()->json([
            'message' => $message,
            'data' => $messagesData
        ], $status);
    }
}
