<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExchangeRateRequest;
use App\Http\Resources\ExchangeRateResource;
use App\Models\ExchangeRate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExchangeRateController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', ExchangeRate::class);

        $query = ExchangeRate::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(ExchangeRateResource::collection($items), 'ExchangeRate list retrieved successfully');
    }

    public function store(ExchangeRateRequest $request): JsonResponse
    {
        $this->authorize('create', ExchangeRate::class);

        $exchangeRate = ExchangeRate::create($request->validated());

        return $this->success(new ExchangeRateResource($exchangeRate), 'ExchangeRate created successfully', 201);
    }

    public function show(ExchangeRate $exchangeRate): JsonResponse
    {
        $this->authorize('view', $exchangeRate);

        return $this->success(new ExchangeRateResource($exchangeRate), 'ExchangeRate retrieved successfully');
    }

    public function update(ExchangeRateRequest $request, ExchangeRate $exchangeRate): JsonResponse
    {
        $this->authorize('update', $exchangeRate);

        $exchangeRate->update($request->validated());

        return $this->success(new ExchangeRateResource($exchangeRate), 'ExchangeRate updated successfully');
    }

    public function destroy(ExchangeRate $exchangeRate): JsonResponse
    {
        $this->authorize('delete', $exchangeRate);

        $exchangeRate->delete();

        return $this->success(null, 'ExchangeRate deleted successfully');
    }
}
