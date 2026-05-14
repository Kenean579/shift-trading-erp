<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $attributes = [];
        if ($this->relationLoaded('attributeValues')) {
            foreach ($this->attributeValues as $attributeValue) {
                $attributes[] = [
                    'attribute_id' => $attributeValue->attribute_definition_id,
                    'name' => $attributeValue->attributeDefinition->name ?? ('attr_'.$attributeValue->attribute_definition_id),
                    'value' => $attributeValue->value,
                ];
            }
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'sku' => $this->sku,
            'description' => $this->description,
            'base_unit_id' => $this->base_unit_id,
            'base_unit' => new UnitResource($this->whenLoaded('baseUnit')),
            'image_path' => $this->image_path,
            'image_url' => $this->image_path ? asset('storage/' . $this->image_path) : null,
            'is_active' => $this->is_active,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'categories' => CategoryResource::collection($this->whenLoaded('categories')),
            'attributes' => $this->when($this->relationLoaded('attributeValues'), $attributes),
            'batches' => BatchResource::collection($this->whenLoaded('batches')),
            'stock_items' => StockItemResource::collection($this->whenLoaded('stockItems')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
