<?php

namespace App\Utils;


class AppConstants extends CommonConsts
{
    const TB_FILES = 'files';
    const TB_TASKS = 'tasks';
    const TB_TASK_PARAMS = 'task_params';
    const TB_TASK_VERTICES = 'task_vertices';
    const TB_TASK_JSONS = 'task_jsons';
    const TB_RESULTS = 'results';
    const TB_MEMBERS = 'members';

    const FLG_TASK_TYPE_PERSON = 1;
    const FLG_TASK_TYPE_VEHICLE = 2;

    const FLG_FILE_STATUS_UPLOADING = 1;
    const FLG_FILE_STATUS_UPLOADED = 2;

    const KEY_ROLES_NAME = "roles";

    const FLG_ROLE_SYSTEM_ADMIN = 'system_admin';

    const FLG_ROLE_ADMIN = 'admin';

    const FLG_ROLE_LAWYER = 'lawyer';

    const FLG_ROLE_GENDERAL_USER = 'general_user';

    const FLG_TASK_STATUS_UPLOADING = 1;
    const FLG_TASK_STATUS_UPLOADED = 2;
    const FLG_TASK_STATUS_PAID = 3;
    const FLG_TASK_STATUS_CONFIGED = 4;
    const FLG_TASK_STATUS_RUNNING = 5;
    const FLG_TASK_STATUS_COMPLETED_OK = 6;
    const FLG_TASK_STATUS_COMPLETED_ERROR = 8;

    const FLG_TASK_JSON_TYPE_POLYGON_AREA = 1;
    const FLG_TASK_JSON_TYPE_SUBMIT_TASK = 2;

    const STRIPE_STATUS=[
        //成功付款后才能激活订阅
        "incomplete"=> "incomplete",
        //订阅中
        "active"=> "active",
        //订阅处于试用期
        "trialing" => "trialing",
        //订阅已被取消
        "canceled" => "canceled",
    ];

    const SUBSCRIPTION_QUANTITY = 1;
}