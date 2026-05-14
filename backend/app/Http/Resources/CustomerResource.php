<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_name' => $this->company_name,
            'contact_person' => $this->contact_person,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'tax_id' => $this->tax_id,
            'country' => $this->country,
            'currency_preference' => $this->currency_preference,
            'credit_limit' => $this->credit_limit,
            'payment_term_id' => $this->payment_term_id,
            'payment_term' => new PaymentTermResource($this->whenLoaded('paymentTerm')),
            'incoterm_preference' => $this->incoterm_preference,
            'custom_fields' => $this->custom_fields,
            'price_lists' => PriceListResource::collection($this->whenLoaded('priceLists')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
