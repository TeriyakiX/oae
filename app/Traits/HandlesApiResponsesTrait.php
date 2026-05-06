<?php

declare(strict_types=1);

namespace App\Traits;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Throwable;

trait HandlesApiResponsesTrait
{
    protected function executeAction(Closure $action, string $successMessage, int $successStatus = Response::HTTP_OK): JsonResponse
    {
        try {
            $data = $action();

            return response()->json([
                'success' => true,
                'message' => __($successMessage),
                'data' => $data,
            ], $successStatus);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $e->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (Throwable $e) {
            $statusCode = is_int($e->getCode()) && $e->getCode() >= 100 && $e->getCode() < 600
                ? $e->getCode()
                : Response::HTTP_INTERNAL_SERVER_ERROR;

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], $statusCode);
        }
    }

    protected function executeVoidAction(Closure $action, string $successMessage, int $successStatus = Response::HTTP_OK): JsonResponse
    {
        try {
            $action();

            return response()->json([
                'success' => true,
                'message' => __($successMessage),
            ], $successStatus);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $e->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (Throwable $e) {
            $statusCode = is_int($e->getCode()) && $e->getCode() >= 100 && $e->getCode() < 600
                ? $e->getCode()
                : Response::HTTP_INTERNAL_SERVER_ERROR;

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], $statusCode);
        }
    }
}
