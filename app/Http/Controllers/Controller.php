<?php
namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class Controller
{
    //For handling exceptions in a specific block of code
    protected function handle(callable $callback)
    {
        try {
            return $this->success($callback());
        } catch (\Exception $e) {
            return $this->error($e->getMessage(), 500);

        }
    }

    // For executing a callback function and handling exceptions
    protected function execute(callable $callback)
    {
        try {
            return $callback();
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }

    /** 200 success wrapper */
    protected function success(
        mixed $data = null,
        string $message = 'OK',
        int $status = 200
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }

    /** 4xx / 5xx error wrapper */
    protected function error(
        string $message,
        int $status = 400,
        mixed $errors = null
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
        ], $status);
    }

    /** Paginated resource collection */
    protected function paginated(
        LengthAwarePaginator $paginator,
        string $resourceClass
    ): JsonResponse {
        return response()->json(
            $resourceClass::collection($paginator)
                ->response()->getData(true)
        );
    }
}
