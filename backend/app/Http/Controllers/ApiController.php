<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class ApiController extends Controller
{
    /**
     * Return a success JSON response.
     */
    protected function success(mixed $data = null, string $message = 'Success', int $code = Response::HTTP_OK): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    /**
     * Return an error JSON response.
     */
    protected function error(string $message = 'Error', int $code = Response::HTTP_BAD_REQUEST, mixed $errors = null): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors,
        ], $code);
    }

    /**
     * Return a paginated JSON response.
     */
    protected function paginated(ResourceCollection $collection, string $message = 'Success'): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $collection->response()->getData()->data,
            'meta' => $collection->response()->getData()->meta ?? null,
            'links' => $collection->response()->getData()->links ?? null,
        ]);
    }

    /**
     * Apply dynamic filtering and sorting to a query builder.
     */
    protected function applyFilters($query, Request $request)
    {
        if ($request->has('sort')) {
            $sortParams = explode(',', $request->query('sort'));
            foreach ($sortParams as $sort) {
                $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
                $column = ltrim($sort, '-');
                $query->orderBy($column, $direction);
            }
        } else {
            $query->orderBy('id', 'desc'); // default sort
        }

        if ($request->has('filter') && is_array($request->query('filter'))) {
            foreach ($request->query('filter') as $field => $value) {
                if (is_array($value)) {
                    $query->whereIn($field, $value);
                } else {
                    $query->where($field, 'like', "%{$value}%");
                }
            }
        }

        return $query;
    }
}
