<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Symfony\Component\HttpFoundation\Response;

class APIController extends BaseController
{
    use DispatchesJobs, ValidatesRequests;

    /**
     * Return expected success response
     *
     * @param array $data
     * @param string $message
     * @param int $code
     */
    protected function successResponse($data = [], $message = '', $code = Response::HTTP_OK): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Return expected error response
     *
     * @param  array  $data
     * @param  string  $message
     * @param  int|null  $code
     */
    protected function errorResponse($data = null, $message = '', $code = Response::HTTP_BAD_REQUEST): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'data' => $data,
        ], $code);
    }
}
