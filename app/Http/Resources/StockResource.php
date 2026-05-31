<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StockResource extends JsonResource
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
            'product_name' => $this->product->name,
            'before_stock' => $this->before_stock,
            'after_stock' => $this->after_stock,
            'type' => $this->type,
            'reason' => $this->reason,
            'date' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
