<?php

namespace App\Traits;

trait ApiResponseTrait
{
    protected function success($data = null, $message = '')
    {
        return response()->json([
            'status'  => 200,
            'message' => $message,
            'data'    => $data
        ], 200);
    }

    protected function error($message = 'Error', $status = 400, $data = null)
    {
        return response()->json([
            'status'  => $status,
            'message' => $message,
            'data'    => $data
        ], $status);
    }
}
