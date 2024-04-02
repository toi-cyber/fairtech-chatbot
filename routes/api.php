<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get(
        '/user',
        [App\Http\Controllers\UserController::class, 'getUserDetail']
    );

    //更新密码
    Route::post(
        '/user/password/update',
        [App\Http\Controllers\UserController::class, 'updatePassword']
    );

    //用户退会
    Route::delete(
        '/user/delete',
        [App\Http\Controllers\UserController::class, 'destroy']
    );

    Route::get(
        '/lawyerinfoByUserId',
        [
            App\Http\Controllers\LawyerController::class,
            'getLawyerIdByUserId'
        ]
    );

    //更新user信息
    Route::put(
        '/users/{user_id}',
        [App\Http\Controllers\UserController::class, 'update']
    );

    //删除律师前，判断律师的订阅状态
    Route::get(
        '/lawyers/checkLawyerDeletionStatus',
        [App\Http\Controllers\LawyerController::class, 'checkLawyerDeletionStatus']
    );

    //更新会社信息
    Route::post(
        '/companies/{company_id}',
        [App\Http\Controllers\CompanyController::class, 'update']
    );

    //创建律师
    Route::post(
        '/createlawyer/{company_id}',
        [App\Http\Controllers\LawyerController::class, 'store']
    );
    
    //更新律师信息
    Route::post(
        '/updatelawyer/{company_id}',
        [
            App\Http\Controllers\LawyerController::class, 'update'
        ]
    );
    //删除律师
    Route::delete(
        '/deletelawyer/{lawyer_id}',
        [App\Http\Controllers\LawyerController::class, 'destroy']
    );

    //カード決済
    Route::post(
        '/stripe/session',
        [App\Http\Controllers\StripePaymentsController::class, 'createStripeSession']
    );

    Route::post(
        '/stripe/manage',
        [App\Http\Controllers\StripePaymentsController::class, 'manageStripeSession']
    );

    //相談履歴保存
    Route::post(
        '/chat',
        [App\Http\Controllers\ChatController::class, 'save']
    );

    //获取相談履歴
    Route::get(
        '/chat',
        [App\Http\Controllers\ChatController::class, 'index']
    );

    //削除相談履歴
    Route::delete(
        '/chat',
        [App\Http\Controllers\ChatController::class, 'destroy']
    );

    //获取用户当日的提问次数
    Route::get(
        '/daily-questions-count',
        [App\Http\Controllers\ChatController::class, 'getDailyQuestionsCount']
    );
});

Route::get(
    '/stripe/success',
    [App\Http\Controllers\StripePaymentsController::class, 'success']
);

Route::any(
    '/stripe/webhook',
    [App\Http\Controllers\StripePaymentsController::class, 'stripeWebhook']
);

//弁護士注册
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'store']);
//一般用户注册
Route::post('/generalregister', [App\Http\Controllers\Auth\RegisterController::class, 'registerGeneral']);

//version0 用户注册
Route::post('/kregister', [App\Http\Controllers\Auth\RegisterController::class, 'kstore']);

//通过会社code获取会社信息
Route::get('/companyinfobypath', [App\Http\Controllers\CompanyController::class, 'getCompanyInfoByPath']);
//通过会社conpany_id获取会社信息
Route::get('/companyinfobyid', [App\Http\Controllers\CompanyController::class, 'getCompanyInfoById']);

//创建事務所
// Route::post('/createcompany', [App\Http\Controllers\CompanyController::class, 'store']);

//获取公司下的所有律师信息
Route::get('/lawyersbycompanyid', [App\Http\Controllers\LawyerController::class, 'getLawyersByCompanyId']);
//获取所有律师信息
Route::get('/alllawyers', [App\Http\Controllers\LawyerController::class, 'getAllLawyers']);

//获取律师信息，通过公司company_id或者uniq_code，和律师lawyer_id
Route::get('/lawyerinfo', [App\Http\Controllers\LawyerController::class, 'getLawyerInfo']);

//该项api已经被stream流式传输代替
// Route::post('/openai', [App\Http\Controllers\OpenAIController::class, 'getOpenAiResult']);
//调用chatpgt，实时响应答案
Route::get('/openai-stream', [App\Http\Controllers\OpenAIController::class, 'getOpenAiStreamResult']);
// Route::get('/chatbot', [App\Http\Controllers\OpenAIController::class, 'getGptResultByBotId']);
//调用谷歌接口，文字转语音
Route::post('/texttospeech', [App\Http\Controllers\TextToSpeechController::class, 'convertTextToSpeech']);

//调用第三方接口，根据一段文本和图片生成视频id
// Route::post('create-ai-video/{company_id}', [App\Http\Controllers\OpenAIController::class, 'createAIVideo']);
//通过上一步的id，拿到视频地址
// Route::get('get-ai-video', [App\Http\Controllers\OpenAIController::class, 'getAIVideo']);
//一步到位，收到之后，直接返回视频
Route::post('get-avatar-video/{company_id}', [App\Http\Controllers\OpenAIController::class, 'getAvatarVideo']);


//查看可以调用openai的model
//Route::get('/getOpenAiModels', [App\Http\Controllers\OpenAIController::class, 'getOpenAiModels']);
//查看可听的voice
// Route::get('/speech-list', [App\Http\Controllers\TextToSpeechController::class, 'list_voices']);

Route::get('/getplans', [App\Http\Controllers\PlanController::class, 'getPlans']);
Route::get('/getplans/{type}', [App\Http\Controllers\PlanController::class, 'getPlansByType']);

