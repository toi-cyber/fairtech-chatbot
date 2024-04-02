<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Utils\AppConstants;

class OpenAIResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $this[AppConstants::RES_JSON_KEY_STATUS]
            = AppConstants::RES_JSON_STATUS_NORMAL;
        return parent::toArray($request);
    }
}
