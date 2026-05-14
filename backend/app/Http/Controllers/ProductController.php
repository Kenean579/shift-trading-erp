<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\ProductAttributeValue;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Product::class);

        $query = Product::with(['baseUnit', 'categories', 'attributeValues.attributeDefinition']);
        $query = $this->applyFilters($query, $request);

        $perPage = $request->input('per_page', 15);
        $items = $query->paginate($perPage);

        return $this->paginated(ProductResource::collection($items), 'Product list retrieved successfully');
    }

    public function store(ProductRequest $request): JsonResponse
    {
        $this->authorize('create', Product::class);

        $product = \DB::transaction(function () use ($request) {
            $data = $request->validated();
            $data['created_by'] = $request->user()->id;
            $data['updated_by'] = $request->user()->id;

            $product = Product::create($data);

            if ($request->has('category_ids')) {
                $product->categories()->sync($request->category_ids);
            }

            if (isset($data['attributes']) && is_array($data['attributes'])) {
                foreach ($data['attributes'] as $attr) {
                    ProductAttributeValue::create([
                        'product_id' => $product->id,
                        'attribute_definition_id' => $attr['attribute_definition_id'],
                        'value' => is_array($attr['value']) ? json_encode($attr['value']) : $attr['value'],
                    ]);
                }
            }

            return $product;
        });

        return $this->success(new ProductResource($product->load(['categories', 'attributeValues.attributeDefinition'])), 'Product created successfully', 201);
    }

    public function show(Product $product): JsonResponse
    {
        $this->authorize('view', $product);

        return $this->success(new ProductResource($product), 'Product retrieved successfully');
    }

    public function update(ProductRequest $request, Product $product): JsonResponse
    {
        $this->authorize('update', $product);

        $product->update($request->validated());

        return $this->success(new ProductResource($product), 'Product updated successfully');
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->authorize('delete', $product);

        $product->delete();

        return $this->success(null, 'Product deleted successfully');
    }

    public function syncAttributes(Request $request, Product $product): JsonResponse
    {
        $this->authorize('update', $product);

        $validated = $request->validate([
            'attributes' => 'required|array',
            'attributes.*.attribute_definition_id' => 'required|exists:attribute_definitions,id',
            'attributes.*.value' => 'required',
        ]);

        // Remove old attributes
        ProductAttributeValue::where('product_id', $product->id)->delete();

        // Add new attributes
        $inserts = [];
        foreach ($validated['attributes'] as $attr) {
            $inserts[] = [
                'product_id' => $product->id,
                'attribute_definition_id' => $attr['attribute_definition_id'],
                'value' => is_array($attr['value']) ? json_encode($attr['value']) : $attr['value'],
            ];
        }

        ProductAttributeValue::insert($inserts);

        return $this->success(new ProductResource($product->load('attributeValues.attributeDefinition')), 'Attributes synced successfully');
    }
}
