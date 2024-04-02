<?php

namespace App\Http\Resources;

use App\Utils\AppConstants;
use Illuminate\Http\Resources\Json\JsonResource;

class SimpleResource extends JsonResource
{

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     *
     * @return array
     */
    public function toArray($request)
    {
        $this[AppConstants::RES_JSON_KEY_STATUS]
          = AppConstants::RES_JSON_STATUS_NORMAL;

        return $this->resource;
    }
}
