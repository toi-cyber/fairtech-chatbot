<?php

namespace App\Utils;


class ApiConstants extends CommonConsts
{

    // リクエスト
    // デフォルト値
    const REQ_V_1_ISFIXED_DEF = 'true';
    const REQ_V_1_CAMERATYPE_DEF = '0';

    const REQ_V_2_VIEW_ID_DEF = '1';

    const REQ_V_3_DID_DEF = '-1';
    const REQ_V_3_DRIVING_DIRECTION_DEF = '-1';
    const REQ_V_3_LANE_TYPE_DEF = '0';
    const REQ_V_3_TURN_ID_DEF = '-1';
    const REQ_V_3_TID_DEF = '-1';

    const REQ_V_TASK_START_TIME = '2023/01/01 00:00:00';
    const REQ_V_TASK_SCALE = 1;

    // 選択値
    const REQ_V_3_FID_VEHICLE = '32';
    const REQ_V_3_FID_PERSON = '96';


    // レスポンス
    const RES_JSON_STATUS_OK = 200;

    const RES_JSON_COMPLETE_STATUS_OK = 200;
    const RES_JSON_COMPLETE_STATUS_NOT_COMPLETED = 901;
    const RES_JSON_COMPLETE_STATUS_FILE_TRANSFORM_PROCESS = -3;

    //chatgpt常量
    const ROLE = "role";
    const CONTENT = "content";
    const USER = "user";
    const SYS = "system";
    const ASSISTANT = "assistant";
}
