<?php

namespace App\Utils;


class TableConstants
{
    // 共通
    const KEY_PRIMARY_ID = "id";
    const KEY_CREATOR_ID = "creator_id";
    const KEY_UPDATER_ID = "updater_id";
    const KEY_CREATED_AT = "created_at";
    const KEY_UPDATED_AT = "updated_at";

    //ユーザー関連
    const TB_USERS = "users";
    const KEY_USERS_PASSWORD = "password";
    const KEY_USERS_EMAIL = "email";
    const KEY_USERS_LASTNAME = "lastname";
    const KEY_USERS_FIRSTNAME = "firstname";
    const KEY_USERS_GENDER = "gender";

    //法律事務所関連
    const TB_COMPANIES = "companies";
    const KEY_COMPANIES_COMPANY_ID = "company_id";
    const KEY_COMPANIES_COMPANY_NAME = "company_name";
    const KEY_COMPANIES_COMPANY_DESCRIPTION = "company_description";
    const KEY_COMPANIES_COMPANY_LOGO = "company_logo";
    const KEY_COMPANIES_LOGO_URL = "logo_url";
    const KEY_COMPANIES_UNIQ_CODE = "uniq_code";
    const KEY_COMPANY_ID = "company_id";
    const KEY_COMPANY_URL = "company_url";
    const KEY_COMPANY_ADDRESS = "company_address";
    const KEY_COMPANY_TEL_NUM = "company_tel_num";

    //弁護士関連
    const TB_LAWYERS = "lawyers";
    const KEY_LAWYERS_LAWYER_ID = "lawyer_id";
    const KEY_LAWYERS_VERIFIED_AT = "verified_at";
    const KEY_LAWYERS_LAWYER_NAME = "lawyer_name";
    const KEY_LAWYERS_LAWYER_AVATAR = "lawyer_avatar";
    const KEY_LAWYERS_LAWYER_AI_AVATAR = "lawyer_ai_avatar";
    const KEY_LAWYERS_LAWYER_IS_AI_AVATAR = "lawyer_is_ai_avatar";
    const KEY_LAWYERS_LAWYER_JOB = "lawyer_job";
    const KEY_LAWYERS_JOB_TITLE = "job_title";
    const KEY_LAWYERS_LAWYER_INTRO = "lawyer_intro";
    const KEY_LAWYERS_LAWYER_GENDER = "lawyer_gender";
    const KEY_LAWYERS_LAWYER_LIKES = "lawyer_likes";
    const KEY_LAWYERS_LAWYER_PLAN = "lawyer_ai_plan";
    const KEY_LAWYERS_USER_ID = "user_id";
    const KEY_LAWYERS_LAWYER_NUMBER = "lawyer_number";
    const KEY_LAWYERS_LAWYER_URL = "lawyer_url";
    const KEY_LAWYERS_LAWYER_SPECIALTY = "lawyer_specialty";
    const KEY_LAWYERS_LAWYER_GOOD_SPECIALTY = "lawyer_good_specialty";
    const KEY_LAWYERS_LAWYER_PHONE = "phone";
    const KEY_LAWYERS_LAWYER_LINE = "line_id";

    //chat関連
    const TB_CHATS = "chats";
    const KEY_CHATS_LAWYER_ID = "lawyer_id";
    const KEY_CHATS_USER_ID = "user_id";
    const KEY_CHATS_CHAT_ID = "chat_id";
    const KEY_CHATS_QUESTION = "question";
    const KEY_CHATS_ANSWER = "answer";
    const KEY_CHATS_IS_FAVORITE = "is_favorite"; 

    //subscriptions相关
    const TB_SUBSCRIPTIONS = "subscriptions";
    const KEY_SUBSCRIPTIONS_USER_ID = "user_id";
    const KEY_SUBSCRIPTIONS_NAME = "name";
    const KEY_SUBSCRIPTIONS_SESSION_ID = "session_id";
    const KEY_SUBSCRIPTIONS_SUBSCRIPTION_ID = "subscription_id";
    const KEY_SUBSCRIPTIONS_STRIPE_STATUS = "stripe_status";
    const KEY_SUBSCRIPTIONS_PLAN_ID = "plan_id";
    const KEY_SUBSCRIPTIONS_QUANTITY  = "quantity";
    const KEY_SUBSCRIPTIONS_TRIAL_ENDS_AT = "trial_ends_at";
    const KEY_SUBSCRIPTIONS_ENDS_AT = "ends_at";

}
