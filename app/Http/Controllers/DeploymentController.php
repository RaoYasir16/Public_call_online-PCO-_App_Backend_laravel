<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Throwable;

class DeploymentController extends Controller
{
    /**
     * Run the deployment script
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $messagesData = [];
        $status = 200;
        $message = "Deployment initiated";

        $messagesData[] = "=== SIMPLE DEPLOYMENT WITH PROCESS ===";
        $messagesData[] = "Starting deployment at: " . now();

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

            // Execute the script using Process::run
            $result = $this->runScript($scriptPath);

            if (str_contains($result, 'successfully')) {
                $messagesData[] = "Script executed successfully";
                $messagesData[] = "Output: " . $result;
                $messagesData[] = "Deployment completed at: " . now();
                Log::info('Deployment completed successfully', $messagesData);
            } else {
                throw new Exception("Script execution failed: " . $result);
            }
        } catch (Throwable $e) {
            $status = 500;
            $message = "Deployment failed";
            $messagesData[] = "Error: " . $e->getMessage();
            $messagesData[] = "Error file: " . $e->getFile() . ":" . $e->getLine();
            Log::error('Deployment failed', $messagesData);
        }

        return response()->json([
            'message' => $message,
            'data' => $messagesData
        ], $status);
    }

    /**
     * Run the script
     *
     * @param string $scriptPath
     * @return string
     */
    private function runScript($scriptPath)
    {
        // Execute the script
        $result = Process::run(['bash', $scriptPath]);

        // Check if the process was successful
        if ($result->successful()) {
            return "Script executed successfully. Output: " . $result->output();
        }
        return "Script execution failed. Error: " . $result->errorOutput();

    }
}
