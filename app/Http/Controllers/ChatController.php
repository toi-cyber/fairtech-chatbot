<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Utils\AppConstants;
use App\Utils\TableConstants;
use App\Http\Resources\SimpleResource;
use App\Http\Resources\AppErrorResource;
use App\Http\Resources\ChatCollection;
use App\Repositories\Base\ChatRepositoryInterface;
use App\Utils\CommonFunc;

class ChatController extends Controller
{
    private $chatRepository;

    public function __construct(
        ChatRepositoryInterface $chatRepository
    ) {
        $this->chatRepository = $chatRepository;
    }

    public function index(Request $request){
        $is_order_by = $request->input("isOrderBy") ?? true;
        $is_group_by = $request->input("isGroupBy") ?? false;

        if(gettype($is_group_by)!== "boolean"){
            $is_group_by = CommonFunc::convertToBoolean($is_group_by);
        }

        if (gettype($is_order_by) !== "boolean") {
            $is_order_by = CommonFunc::convertToBoolean($is_order_by);
        }

        $chats = $this->chatRepository->index($is_order_by, $is_group_by);
        
        return new ChatCollection($chats, $is_group_by);
    }
    
    public function save(Request $request){
        $data = Validator::make(
            $request->all(),
            [
                TableConstants::KEY_CHATS_LAWYER_ID => ['required', 'string', 'max:20'],
                TableConstants::KEY_CHATS_QUESTION => ['required'],
                TableConstants::KEY_CHATS_ANSWER => ['required'],
            ],
            [],
            [
                TableConstants::KEY_CHATS_LAWYER_ID       => '法律業務資格者ID',
                TableConstants::KEY_CHATS_QUESTION       => '問題',
                TableConstants::KEY_CHATS_ANSWER       => '回答',
            ]
        )->validate(); 

        $result = $this->chatRepository->save($data);

        return new SimpleResource([AppConstants::RES_JSON_KEY_MSG => $result['message'],"chat_id"=>$result["chat_id"]]);
    }

    public function destroy(Request $request){
        if(!$request->has("type")){
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => '削除タイプが指定されていないため、相談履歴削除処理に失敗しました。'
                ]
            );
        }

        if(!$request->has("id")){
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => 'IDが指定されていないため、相談履歴削除処理に失敗しました。'
                ]
            );
        }

        $result = $this->chatRepository->destroy($request->input("id"),$request->input("type"));

        if (isset($result['error'])) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => $result['error']
                ]
            );
        }

        return new SimpleResource([AppConstants::RES_JSON_KEY_MSG => $result['message']]);
    }

    public function getDailyQuestionsCount(){
        $count = $this->chatRepository->getDailyQuestionsCount();

        return response()->json(['count' => $count]);
    }
}
