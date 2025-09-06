<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class Controller
{
    /**
     * Return response in JSON
     *
     * @param array $data
     */
    public function returnJsonResponse(
        string $message = 'Request Processed Successfully',
        mixed  $data = [],
        bool   $onlyData = false,
        int    $status = 200,
        bool   $success = true
    ): JsonResponse {
        if ($onlyData) {
            return response()->json($data, $status);
        }
        return response()->json(array_merge([
            'success' => $success,
            'message' => $message,
        ], $data), $status);
    }
}
