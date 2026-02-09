<?php

namespace App\Traits;

trait JsonResponse
{
    public function sendResponseSuccess($result, $message)
    {
        $response = [
            'success'   => true,
            'data'      => $result,
            'message'   => $message,
            'code'      => 200
        ];

        return $response;
    }
    
    public function sendResponseFailure($result, $message)
    {
        $response = [
            'success'   => false,
            'data'      => $result,
            'message'   => $message,
            'code'      => 400
        ];

        return $response;
    }
    
    public function sendResponseNotFound($result, $message)
    {
        $response = [
            'success'   => false,
            'data'      => $result,
            'message'   => $message,
            'code'      => 404
        ];

        return $response;
    }
    
    public function sendValidateFailApi($result, $message)
    {
        $response = [
            'success'   => false,
            'data'      => $result,
            'message'   => $message,
            'code'      => 422
        ];

        return response()->json($response);
    }
}