<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Utils\TableConstants;
use Carbon\Carbon;

class ChatResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public static $wrap = 'chat';
    public function toArray(Request $request): array
    {
        $lawyer=$this->lawyer;

        if(!empty($lawyer)&& $lawyer->user){
            $k_name = $lawyer->user->lastname . " " . $lawyer->user->firstname;
        }

        $lawyer_name = $k_name ?? "この法律業務資格者は既に退会済みです";

        $carbonDate = Carbon::parse($this[TableConstants::KEY_CREATED_AT]);
        $formattedDate = $carbonDate->format('Y.m.d');

        return [
            TableConstants::KEY_CHATS_CHAT_ID => $this[TableConstants::KEY_CHATS_CHAT_ID],
            TableConstants::KEY_LAWYERS_LAWYER_NAME => $lawyer_name,
            TableConstants::KEY_CHATS_QUESTION => $this[TableConstants::KEY_CHATS_QUESTION],
            TableConstants::KEY_CHATS_ANSWER => $this[TableConstants::KEY_CHATS_ANSWER],
            TableConstants::KEY_CREATED_AT => $formattedDate,
        ];
        
    }
    
    public function with($request)
    {
        return [
            'status' => 1,
            'message' => 'success',
        ];
    }
}
