<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class DeploymentController extends Controller
{
    public function index(Request $request)
    {
        $messagesData[] = "Triggering Auto Deployment on " . config('app.url');
        $githubPayload = $request->getContent();
        $githubHash = $request->header('X-Hub-Signature');
        $localToken = env('DEPLOY_SECRET');
        $localHash = 'sha1=' . hash_hmac('sha1', $githubPayload, $localToken, false);
        if (hash_equals($githubHash, $localHash)) {
            // Define the full path to your deployment script
            $scriptPath = base_path('.bash/deploy.sh');

            // sleep for 10 second before auto deployment
            sleep(10);

            // Create a Process to execute the script
            $process = new Process([$scriptPath]);
            $process->run(function ($type, $buffer): void {
                echo $buffer;
            });

            $messagesData[] = $process->getOutput();
            $message = "Auto Deployment Completed " . config('app.url');
            $status = 200;
        } else {
            $status = 401;
            $message = "Your are not authorized to perform this action on " . config('app.url');
        }

        Log::info($message, $messagesData);

        return response()->json(
            [
                'message' => $message,
            ],
            $status
        );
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
