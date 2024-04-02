<?php

namespace App\Http\Controllers;

use OpenAI\Laravel\Facades\OpenAI;
use App\Http\Resources\OpenAIResource;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Log;
use App\Utils\ApiConstants;
use App\Http\Resources\AppErrorResource;
use App\Models\ChatHistory;
use App\Utils\AppConstants;
use App\Repositories\Base\LawyerRepositoryInterface;
use App\Repositories\Base\CompanyRepositoryInterface;
use Auth;
use Str;

class OpenAIController extends Controller
{
    private $companyRepository;
    private $lawyerRepository;
    private $authorization;

    public function __construct(
        CompanyRepositoryInterface $companyRepository,
        LawyerRepositoryInterface $lawyerRepository
    ) {
        $this->authorization = config('app.d_id_token');
        $this->companyRepository = $companyRepository;
        $this->lawyerRepository = $lawyerRepository;
    }

    public function isModeration($question)
    {
        /** @var \OpenAI\API\Resources\Moderation $response */
        $response = OpenAI::moderations()->create([
            'model' => 'text-moderation-latest',
            'input' => $question,
        ]);

        $response->id; // modr-5xOyuS
        $response->model; // text-moderation-003

        foreach ($response->results as $result) {
            if ($result->flagged) {
                return true;
            } else {
                return false;
            }
            $result->flagged; // true

            foreach ($result->categories as $category) {
                $category->category->value; // 'violence'
                $category->violated; // true
                $category->score; // 0.97431367635727
            }
        }

        $response->toArray(); // ['id' => 'modr-5xOyuS', ...]
    }

    public function getOpenAiStreamResult(Request $request)
    {
        if (!$request->has('question')) {
            $response = new StreamedResponse(function () {
                // 发生异常时，使用 echo 语句发送一个错误消息
                echo "data: 申し訳ありません、システムエラーが発生しました。\n\n";
                ob_flush();
                flush();
            });
            $response->headers->set('Content-Type', 'text/event-stream');
            $response->headers->set('Cache-Control', 'no-cache');
            $response->headers->set('X-Accel-Buffering', 'no');
            return $response;
        } else {
            if ($this->isModeration($request->query('question'))) {
                $response = new StreamedResponse(function () {
                    // 发生异常时，使用 echo 语句发送一个错误消息
                    echo "data: ご質問にお答えできなくて申し訳ありません。\n\n";
                    ob_flush();
                    flush();
                });
                $response->headers->set('Content-Type', 'text/event-stream');
                $response->headers->set('Cache-Control', 'no-cache');
                $response->headers->set('X-Accel-Buffering', 'no');
                return $response;
            }
            // 设置事件流的 MIME 类型
            header('Content-Type: text/event-stream');
            // 设置事件流的缓存策略
            header('Cache-Control: no-cache');
            header('X-Accel-Buffering: no');

            $question = $request->query('question');
            $chatModel = $request->query('chatModel')=='4'?"gpt-4":"gpt-3.5-turbo";
            $chat_id = $request->query('chat_id');

            //机器人背景设置
            $history[] = [ApiConstants::ROLE => ApiConstants::SYS, ApiConstants::CONTENT => "あなたは日本の法律を熟知するAI法律家です。法律相談と関係がない質問を答える必要がありません。責任も負う必要がありません。"];
            $history[] = [ApiConstants::ROLE => ApiConstants::USER, ApiConstants::CONTENT => $question];
            //todo 上下文关联回复
            if ($request->has('maxtokens')) {
                $maxtokens = $request->query('maxtokens');
                Log::debug("maxtokens:" . $maxtokens);
                $response = OpenAI::chat()->createStreamed([
                    'model' =>  $chatModel,
                    'messages' => $history,
                    'max_tokens' => intval($maxtokens),
                ]);
            }else{
                $response = OpenAI::chat()->createStreamed([
                    'model' =>  $chatModel,
                    'messages' => $history,
                ]);
            }
            $txt = "";
            // 循环发送数据
            foreach ($response as $message) {
                // 转换数据为 EventSource 的格式
                //$data = json_decode($message);
                // Log::debug($message->choices[0]->toArray());
                $finishReason = $message->choices[0]->finishReason;
                if (isset($message->choices[0]->delta->content)) {
                    $content = $message->choices[0]->delta->content;
                    if (strpos($content, "\n") !== false) {
                        $content = str_replace("\n", "<br>", $content);
                    } 
                    $txt .= $content;
                    $event = "data: $content\n\n";
                    // 发送数据
                    echo $event;
                }
                if ($finishReason == 'stop') {
                    echo "event: end\n\n";
                }
                // 刷新输出缓冲区
                echo PHP_EOL;
                ob_flush();
                flush();
            }

            $chatdata = [
                'chat_id' => "c-" . substr((string) Str::uuid(), 0, 13),
                'user_id' => Auth::user() ? Auth::user()->id : '0000000',
                'lawyer_id' => $chat_id,
                'question' => $question,
                'answer' => $txt,
                'is_favorite' => 0,
            ];

            try {
                ChatHistory::storeChatRecord($chatdata);
            } catch (\Exception $e) {
                // 记录错误信息到日志
                Log::error('保存聊天记录失败：' . $e->getMessage() . ', 数据：' . json_encode($chatdata));
            }

            Log::debug("Q&A:", [
                ApiConstants::USER => $question,
                ApiConstants::SYS => $txt
            ]);
        }
    }

    public function getOpenAiResult(Request $request)
    {
        if ($request->has('messages')) {
            $messages = $request->input('messages');
            //Log::debug('Response: ' . json_encode($response, JSON_PRETTY_PRINT));
            return $this->requestChatApi($messages, "gpt-4");
        } else {
            throw new Exception("Missing 'messages' parameter");
        }
    }

    public function requestOpenAiApi($prompt, $model, $tokens): void
    {
        $result = OpenAI::completions()->create([
            'model' => $model,
            'prompt' => $prompt,
            'max_tokens' => $tokens
        ]);
        echo $result['choices'][0]['text'];
    }

    public function getOpenAiModels()
    {
        $response = OpenAI::models()->list();

        $response->object; // 'list'

        foreach ($response->data as $result) {
            $result->id; // 'text-davinci-003'
            $result->object; // 'model'
            \Log::debug('model:' . $result->id . "; object:" . $result->object);
        }

        return new OpenAIResource(
            [
                "response" => $response,
            ]
        );
    }

    public function requestChatApi($messages, $model)
    {
        $response = OpenAI::chat()->create([
            'model' => $model,
            'messages' => $messages,
        ]);

        // echo $response->choices[0]->message->content;

        return new OpenAIResource(
            [
                "content" => $response->choices[0]->message->content,
            ]
        );
    }

    public function getAvatarVideo(Request $request, $company_id){
        $request->validate([
            'lawyer_answer' => 'required',
            "lawyer_id"=>'required',
        ]);

        $result = $this->companyRepository->getIdByCompanyId($company_id);
        if (isset($result['error'])) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => $result['error']
                ]
            );
        }

        $lawyer = $this->lawyerRepository->getLawyerByIdAndCompanyId($request->lawyer_id, $company_id);

        if (isset($lawyer['error'])) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => $result['error']
                ]
            );
        }

        $avatar = $lawyer->ai_avatar_url;

        if($lawyer->user->gender == "M"){
            $voice = "ja-JP-KeitaNeural";
        }else{
            $voice = "ja-JP-NanamiNeural";
        }

        $text =$request->input("lawyer_answer");

        $result = $this->createAvatarVideo($voice, $text, $avatar);

        if(isset($result['error'])){
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => $result['error']
                ]
            );
        }

        $video_id = $result["video_id"];

        Log::debug("video_id: " . $video_id);

        $result = $this->getAIVideoById($video_id);

        if (isset($result['error'])) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => $result['error']
                ]
            );
        }

        $video_url = $result["video_url"];

        return new OpenAIResource(
            [
                "video_url" => $video_url,
            ]
        );
    }

    public function createAvatarVideo(String $voice, String $text, String $avatar){
        $client = new \GuzzleHttp\Client();

        $body = '{
                "script":{
                    "type":"text",
                    "provider":{"type":"microsoft","voice_id":"'. $voice.'"},
                    "ssml":"false",
                    "input":"' . $text . '"
                },
                "config":{"fluent":"false","pad_audio":"0.0"},
                "source_url":"' . $avatar . '"
            }';

        try{
            $response = $client->request('POST', 'https://api.d-id.com/talks', [
                'body' => $body,
                'headers' => [
                    'accept' => 'application/json',
                    'authorization' => $this->authorization,
                    'content-type' => 'application/json',
                ],
            ]);
        }catch(\GuzzleHttp\Exception\RequestException $e){
            $exception_response = $e->getResponse();

            $exception_response_body = $exception_response->getBody();
            $exception_response_body_string = json_decode($exception_response_body, true);
            if(isset($exception_response_body_string["description"])){
                $errorMapping = [
                    "BadRequestError" => "invalid actor url",
                    "AuthorizationError" => "user unauthenticated",
                    "InsufficientCreditsError" => "not enough credits",
                    "PermissionError" => "user has no permission for stitch",
                    "ImageModerationError" => "Automatic content moderation - contact support if you would like to submit for manual review",
                    "CelebrityDetectedError" => "Recognized a celebrity in the provided image - if you have the image rights you can contact support",
                    "TextModerationError" => $exception_response_body_string["description"],
                    "AudioModerationError" => $exception_response_body_string["description"]
                ];
                $errorKind = $exception_response_body_string["kind"];
                $msg = $errorMapping[$errorKind] ?? "Unknown internal error";
            }else{
                $msg = "Unknown internal error";
            }

            Log::error(["exception_response_body" => $exception_response_body_string]);
            return ["error"=> $msg];
        }

        $info = json_decode($response->getBody());
        $video_id = $info->id;

        return ["video_id"=>$video_id];
    }

    public function getAIVideoById(String $video_id){
        $isVideoLoaded = false;
        $maxAttempts = 60;
        $attempts = 0;
        while(!$isVideoLoaded && $attempts < $maxAttempts){
            $client = new \GuzzleHttp\Client();

            try{
                $response = $client->request('GET', 'https://api.d-id.com/talks/' . $video_id, [
                    'headers' => [
                        'accept' => 'application/json',
                        'authorization' => $this->authorization,
                    ],
                ]);
            }catch(\GuzzleHttp\Exception\RequestException $e){
                $exception_response = $e->getResponse();
                $exception_response_body = $exception_response->getBody();
                $exception_response_body_string = json_decode($exception_response_body, true);

                if(isset($exception_response_body_string["kind"])){
                    $errorMapping = [
                        "AuthorizationError" => "user unauthenticated",
                        "NotFoundError" => "not found",
                    ];

                    $errorKind = $exception_response_body_string["kind"];
                    $msg = $errorMapping[$errorKind] ?? "Unknown internal error";
                }else{
                    $msg = "Unknown internal error";
                }

                Log::error(["exception_response" => $exception_response]);
                return ["error" => $msg];
            }

            $info = json_decode($response->getBody());

            if ($info->status == "done") {
                $isVideoLoaded = true;
            } elseif ($info->status == "error") {

                if (isset($info->error->kind)) {
                    $errorMapping = [
                        "DriverError" => "Driver provided is invalid or cannot be loaded",
                        "SourceError" => "Could not load source image or invalid format",
                        "LogoError" => "Could not load logo image or invalid format",
                        "FaceError" => "No valid face detected",
                        "UnknownError" => "Unknown internal error"
                    ];

                    $errorKind = $info->error->kind;
                    $msg = $errorMapping[$errorKind] ?? "Unknown internal error";
                } else {
                    $msg = "Unknown internal error";
                }
              
                Log::error(["error" => $info->error]);
                return ["error" => $msg];
            } else {
                sleep(2);
                $attempts++;
            }
        }

        return ["video_url"=>$info->result_url];
    }

    public function getGptResultByBotId(Request $request)
    {
        // 设置事件流的 MIME 类型
        header('Content-Type: text/event-stream');
        // 设置事件流的缓存策略
        header('Cache-Control: no-cache');
        header('X-Accel-Buffering: no');
        header('Access-Control-Allow-Origin:*');
        header('Access-Control-Allow-Methods:GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers:Content-Type, Authorization');

        if(!$request->has('botkey')){
            $response = new StreamedResponse(function () {
                // 发生异常时，使用 echo 语句发送一个错误消息
                echo "data: 申し訳ありません。\n\n";
                ob_flush();
                flush();
            });
            return;
        }

        if($request->query('botkey') != "3loRnOIlZAcu"){
            $response = new StreamedResponse(function () {
                // 发生异常时，使用 echo 语句发送一个错误消息
                echo "data: 申し訳ありません。\n\n";
                ob_flush();
                flush();
            });
            return;
        }

        if (!$request->has('question')) {
            $response = new StreamedResponse(function () {
                // 发生异常时，使用 echo 语句发送一个错误消息
                echo "data: 申し訳ありません、システムエラーが発生しました。\n\n";
                ob_flush();
                flush();
            });
            return;
        } else {
            $question = $request->query('question');
            $chatModel = $request->query('chatModel') == '4' ? "gpt-4" : "gpt-3.5-turbo";
            $history[] = [ApiConstants::ROLE => ApiConstants::SYS, ApiConstants::CONTENT => ''];
            $history[] = [ApiConstants::ROLE => ApiConstants::USER, ApiConstants::CONTENT => $question];
            if ($request->has('maxtokens')) {
                $maxtokens = $request->query('maxtokens');
                Log::debug("maxtokens:" . $maxtokens);
                $response = OpenAI::chat()->createStreamed([
                    'model' =>  $chatModel,
                    'messages' => $history,
                    'max_tokens' => intval($maxtokens),
                ]);
            } else {
                $response = OpenAI::chat()->createStreamed([
                    'model' =>  $chatModel,
                    'messages' => $history,
                ]);
            }
            $txt = "";
            // 循环发送数据
            foreach ($response as $message) {
                // 转换数据为 EventSource 的格式
                //$data = json_decode($message);
                // Log::debug($message->choices[0]->toArray());
                $finishReason = $message->choices[0]->finishReason;
                if (isset($message->choices[0]->delta->content)) {
                    $content = $message->choices[0]->delta->content;
                    if (strpos($content, "\n") !== false) {
                        $content = str_replace("\n", "<br>", $content);
                    }
                    $txt .= $content;
                    $event = "data: $content\n\n";
                    // 发送数据
                    echo $event;
                }
                if ($finishReason == 'stop') {
                    echo "event: end\n\n";
                }
                // 刷新输出缓冲区
                echo PHP_EOL;
                ob_flush();
                flush();
            }

            Log::debug("chatbot Q&A:", [
                ApiConstants::USER => $question,
                ApiConstants::SYS => $txt
            ]);
        }
    }
}