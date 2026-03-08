<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class BaseApiController extends Controller
{
    protected $status = true;
    protected $message = 'Data retrieved successfully.';
    protected $data = [];
    protected $code = Response::HTTP_OK;

    protected function response()
    {
        return response()->json([
            'status' => $this->status,
            'message' => $this->message,
            'data' => $this->data
        ], $this->code);
    }

    protected function error($message, $code = Response::HTTP_UNPROCESSABLE_ENTITY)
    {
        return response()->json([
            'status' => false,
            'message' => $message,
            'data' => []
        ], $code)->throwResponse();
    }
}
