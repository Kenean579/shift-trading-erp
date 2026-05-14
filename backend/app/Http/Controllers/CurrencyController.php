<?php

namespace App\Http\Controllers;

use App\Http\Requests\CurrencyRequest;
use App\Http\Resources\CurrencyResource;
use App\Models\Currency;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CurrencyController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Currency::class);

        $query = Currency::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(CurrencyResource::collection($items), 'Currency list retrieved successfully');
    }

    public function store(CurrencyRequest $request): JsonResponse
    {
        $this->authorize('create', Currency::class);

        $currency = Currency::create($request->validated());

        return $this->success(new CurrencyResource($currency), 'Currency created successfully', 201);
    }

    public function show(Currency $currency): JsonResponse
    {
        $this->authorize('view', $currency);

        return $this->success(new CurrencyResource($currency), 'Currency retrieved successfully');
    }

    public function update(CurrencyRequest $request, Currency $currency): JsonResponse
    {
        $this->authorize('update', $currency);

        $currency->update($request->validated());

        return $this->success(new CurrencyResource($currency), 'Currency updated successfully');
    }

    public function destroy(Currency $currency): JsonResponse
    {
        $this->authorize('delete', $currency);

        $currency->delete();

        return $this->success(null, 'Currency deleted successfully');
    }
}
