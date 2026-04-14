<?php

namespace App\Http\Controllers\Api;

use Illuminate\Routing\Controller as Controller;

class ApiBaseController extends Controller
{
    protected function success($data = null, $message = '')
    {
        return response()->json([
            'status'  => true,
            'status_code'  => 200,
            'message' => $message,
            'data'    => $data
        ], 200);
    }

    protected function error($message = 'Error', $status = 200, $data = null)
    {
        return response()->json([
            'status'  => false,
            'status_code'  => $status,
            'message' => $message,
            'data'    => $data
        ], $status);
    }
}
