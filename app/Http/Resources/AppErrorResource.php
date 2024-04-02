<?php

namespace App\Http\Resources;

use App\Utils\AppConstants;
use Illuminate\Http\Resources\Json\JsonResource;

class AppErrorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $this[AppConstants::RES_JSON_KEY_STATUS]
          = AppConstants::RES_JSON_STATUS_APP_ERROR;

        return $this->resource;
    }
}
