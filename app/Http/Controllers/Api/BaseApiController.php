<?php

namespace App\Http\Controllers\Api;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class BaseApiController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Return success response
     */
    public function success($data = null, $message = 'Success', $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Backward-compatible alias used by several controllers.
     */
    public function sendResponse($data = null, string $message = 'Success', int $code = 200)
    {
        return $this->success($data, $message, $code);
    }

    /**
     * Return error response
     */
    public function error($message, $code = 400, $errors = null)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    /**
     * Backward-compatible alias used by several controllers.
     */
    public function sendError(string $message, $errors = null, int $code = 400)
    {
        return $this->error($message, $code, $errors);
    }

    /**
     * Backward-compatible aliases (some controllers use these names).
     */
    public function successResponse($data = null, string $message = 'Success', int $code = 200)
    {
        return $this->success($data, $message, $code);
    }

    public function errorResponse(string $message, int $code = 400, $errors = null)
    {
        return $this->error($message, $code, $errors);
    }

    /**
     * Return validation error response
     */
    public function validationError($errors)
    {
        return $this->error('Validation failed', 422, $errors);
    }
}
