<?php

namespace App\Http\Controllers;

use App\Http\Requests\PriceListRequest;
use App\Http\Resources\PriceListResource;
use App\Models\PriceList;
use App\Models\PriceListItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PriceListController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PriceList::class);

        $query = PriceList::query();
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(PriceListResource::collection($items), 'PriceList list retrieved successfully');
    }

    public function store(PriceListRequest $request): JsonResponse
    {
        $this->authorize('create', PriceList::class);

        $priceList = PriceList::create($request->validated());

        return $this->success(new PriceListResource($priceList), 'PriceList created successfully', 201);
    }

    public function show(PriceList $priceList): JsonResponse
    {
        $this->authorize('view', $priceList);

        return $this->success(new PriceListResource($priceList), 'PriceList retrieved successfully');
    }

    public function update(PriceListRequest $request, PriceList $priceList): JsonResponse
    {
        $this->authorize('update', $priceList);

        $priceList->update($request->validated());

        return $this->success(new PriceListResource($priceList), 'PriceList updated successfully');
    }

    public function destroy(PriceList $priceList): JsonResponse
    {
        $this->authorize('delete', $priceList);

        $priceList->delete();

        return $this->success(null, 'PriceList deleted successfully');
    }

    public function syncItems(Request $request, PriceList $priceList): JsonResponse
    {
        $this->authorize('update', $priceList);

        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.currency' => 'required|string|size:3',
        ]);

        // Remove old items
        PriceListItem::where('price_list_id', $priceList->id)->delete();

        // Add new items
        $inserts = [];
        foreach ($validated['items'] as $item) {
            $inserts[] = [
                'price_list_id' => $priceList->id,
                'product_id' => $item['product_id'],
                'unit_price' => $item['unit_price'],
                'currency' => $item['currency'],
            ];
        }

        PriceListItem::insert($inserts);

        return $this->success(new PriceListResource($priceList->load('products')), 'Items synced successfully');
    }
}
