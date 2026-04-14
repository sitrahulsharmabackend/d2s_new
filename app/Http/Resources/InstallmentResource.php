<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Request;

class InstallmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'installment_id' => $this->installment_id,

            // lazy-safe (sirf tab aayega jab relation load ho)
            'name' => $this->whenLoaded(
                'installment',
                fn () => $this->installment->name
            ),
        ];
    }
}
