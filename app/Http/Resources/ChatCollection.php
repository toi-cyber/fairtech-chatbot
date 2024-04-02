<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Utils\TableConstants;
use Carbon\Carbon;


class ChatCollection extends ResourceCollection
{
    protected $is_group_by;

    public function __construct($resource, $is_group_by)
    {
        parent::__construct($resource);

        $this->is_group_by = $is_group_by;
    }

    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        if($this->is_group_by){
            return [
                'chats' => $this->collection->map(function ($chats) {
                    $lawyer = $chats->first()->lawyer;

                    if (!empty($lawyer) && $lawyer->user) {
                        $k_name = $lawyer->user->lastname . " " . $lawyer->user->firstname;
                    }
                    $lawyer_name = $k_name ?? "この法律業務資格者は既に退会済みです";

                    return [
                        'lawyer_id' => $chats->first()->lawyer_id,
                        'lawyer_name' => $lawyer_name,
                        'chat_list' => ChatResource::collection($chats),
                    ];
                })->values(),
                'status' => 1,
            ];

        }else{
            return [
                'chats' => $this->collection->map(function ($chat) {
                    return new ChatResource($chat);
                }),
                'status' => 1,
            ];
        }
    }
}
