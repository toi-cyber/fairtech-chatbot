<?php

namespace App\Repositories\Impl;

use App\Repositories\Base\BaseRepository;
use App\Repositories\Base\ChatRepositoryInterface;
use App\Utils\TableConstants;
use App\Models\Chat;
use App\Models\ChatHistory;
use Carbon\Carbon;
use Auth;
use Str;

class ChatRepository extends BaseRepository
implements ChatRepositoryInterface
{
    public function index($is_order_by_desc, $is_group_by_law){
        if($is_order_by_desc){
            $chats = Chat::where(TableConstants::KEY_CHATS_USER_ID, Auth::user()->id)->latest()->get();
        }else{
            $chats = Chat::where(TableConstants::KEY_CHATS_USER_ID, Auth::user()->id)->oldest()->get();
        }

        if($is_group_by_law){
            $chats = $chats->groupBy('lawyer_id');
        }

        return $chats;
    }

    public function save($data){
        $data[TableConstants::KEY_CHATS_USER_ID] = Auth::user()->id;

        $chat_id = "c-" . substr((string) Str::uuid(), 0, 13);
        $cnt = Chat::where(TableConstants::KEY_CHATS_CHAT_ID, $chat_id)->count();
        if ($cnt > 0) {
            $chat_id = "";
            while ($chat_id == "") {
                $id = "c-" . substr((string) Str::uuid(), 0, 13);
                $cnt = Chat::where(TableConstants::KEY_CHATS_CHAT_ID, $chat_id)->count();
                if ($cnt == 0) {
                    $chat_id = $id;
                }
            }
        }
        $data[TableConstants::KEY_CHATS_CHAT_ID] = $chat_id;
        $data[TableConstants::KEY_CHATS_IS_FAVORITE] = true;
        $chat = new Chat();
        $this->simpleCreate($chat, $data, false);
        return [
            "chat_id" => $chat_id,
            "message" => "相談履歴を保存しました。",
        ];
    }

    public function destroy($id,$type){
        $user_id = Auth::user()->id;

        if($type=="chat"){
            $chat = Chat::where(TableConstants::KEY_CHATS_CHAT_ID, $id)
            ->where(TableConstants::KEY_CHATS_USER_ID,$user_id)
            ->first();
            if (empty($chat)) {
                return ["error" => "その相談履歴が見つかりませんでした。"];
            }

            $is_deleted = $chat->delete();

            if (!$is_deleted) {
                return ["error" => "相談履歴削除処理に失敗しました。"];
            }
        }elseif($type=="lawyer"){
            $chats = Chat::where(TableConstants::KEY_CHATS_LAWYER_ID, $id)
                ->where(TableConstants::KEY_CHATS_USER_ID, $user_id);

            $count = $chats->count();

            if($count==0){
                return ["error" => "その相談履歴が見つかりませんでした。"];
            }

            $is_deleted = $chats->delete();

            if (!$is_deleted) {
                return ["error" => "相談履歴削除処理に失敗しました。"];
            }
        }else{
            return ["error" => "無効なタイプが指定されました。"];
        }

        return ["message" => "相談履歴を削除しました。"];
    }

    public function getDailyQuestionsCount(){
        $today = Carbon::today();
        $user_id = Auth::user()->id;
        $count = ChatHistory::where(TableConstants::KEY_CREATED_AT, '>=', $today)->where("user_id",$user_id)->count();
        return $count;
    }
}