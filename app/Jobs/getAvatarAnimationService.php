<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Lawyer;
use GuzzleHttp\Exception\RequestException;
use Log;
use Storage;

class getAvatarAnimationService implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $lawyer;

    /**
     * Create a new job instance.
     */
    public function __construct(Lawyer $lawyer)
    {
        $this->lawyer = $lawyer->withoutRelations();
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $avatar = $this->lawyer->ai_avatar_url;
        //得到生成的视频id

        $result = $this->createAvatarAnimations($avatar);
        if (isset($result["error"])) {
            \LogService::outErrorLog(
                $result["msg"],
                [
                    'title'         => $result["error"],
                    'statusCode'    => $result["statusCode"],
                ]
            );
            $this->defalutAiAvator();
            return;
        } else {
            $video_id = $result["video_id"];
        }

        Log::info(["video_id" => $video_id]);

        //得到视频的url
        $result = $this->getAIAnimationsById($video_id);
        if (isset($result["error"])) {
            \LogService::outErrorLog(
                $result["msg"],
                [
                    'title'         => $result["error"],
                    'statusCode'    => $result["statusCode"],
                    'details'       => $result["details"],
                ]
            );
            $this->defalutAiAvator();
            return;
        } else {
            $video_url = $result["video_url"];
        }

        //将视频上传到s3
        $result = $this->uploadAnimation($video_url, $this->lawyer);
        if (isset($result["error"])) {
            \LogService::outErrorLog(
                $result["msg"],
                [
                    'title'         => $result["error"],
                    'statusCode'    => $result["statusCode"],
                ]
            );
            $this->defalutAiAvator();
            return;
        } else {
            $path = $result["path"];
        }

        //更新表
        $this->lawyer->lawyer_ai_avatar_animations = $path;
        $is_save = $this->lawyer->save();
        if($is_save){
            Log::info(["message" => "法律業務資格者AIアバターの動画化処理完了"]);
        }else{
            Log::info(["message" => "法律業務資格者AIアバターの動画パスをデータベースに保存する際に失敗しました。"]);
        }
    }

    public function createAvatarAnimations(String $avatar)
    {
        $client = new \GuzzleHttp\Client();

        $body = '{
            "source_url":"' . $avatar . '",
            "driver_url": "bank://nostalgia/"
        }';

        try {
            $response = $client->request('POST', 'https://api.d-id.com/animations', [
                'body' => $body,
                'headers' => [
                    'accept' => 'application/json',
                    'authorization' => config("app.d_id_token"),
                    'content-type' => 'application/json',
                ],
            ]);
            $info = json_decode($response->getBody());
        } catch (RequestException $e) {
            $msg = $e->getMessage();
            return ["error" => "法律業務資格者AIアバターの処理に失敗しました。", "msg" => $msg, "statusCode" => $e->getResponse()->getStatusCode()];
        }

        $video_id = $info->id;

        return ["video_id" => $video_id];
    }

    public function getAIAnimationsById(String $video_id)
    {
        $isVideoLoaded = false;
        $maxAttempts = 10;
        $attempts = 0;
        while (!$isVideoLoaded && $attempts < $maxAttempts) {
            $client = new \GuzzleHttp\Client();
            $response = $client->request('GET', 'https://api.d-id.com/animations/' . $video_id, [
                'headers' => [
                    'accept' => 'application/json',
                    'authorization' => config("app.d_id_token"),
                ],
            ]);

            $info = json_decode($response->getBody());

            Log::debug("create did-animation status:" . $info->status);

            if ($info->status == "done") {
                $isVideoLoaded = true;
            } elseif ($info->status == "error") {
                $msg = "create did-animation error";
                return ["error" => "法律業務資格者AIアバターの処理に失敗しました。", "msg" => $msg, "statusCode" => "999","details"=> $info->error];
            } else {
                sleep(2);
                $attempts++;
            }
        }

        return ["video_url" => $info->result_url];
    }

    public function uploadAnimation($video_url, $lawyer)
    {
        $fileData = file_get_contents($video_url);
        //// 创建临时文件
        $tempFile = tmpfile();
        $tempFilePath = stream_get_meta_data($tempFile)['uri'];
        fwrite($tempFile, $fileData);
        rewind($tempFile);
        $filename = 'lawyer-ai-avatar-animations/' . $lawyer->id . '.mp4';
        Log::debug("Filename: " . $filename);

        try {
            $path = Storage::disk('s3')->putFile('lawyer-ai-avatar', new \Illuminate\Http\File($tempFilePath));
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            return ["error" => "法律業務資格者AIアバター動画のアップロード処理に失敗しました。", "msg" => $msg, "statusCode" => "999"];
        }

        // 删除临时文件
        fclose($tempFile);

        return ["path"=>$path];
    }

    public function defalutAiAvator(){
        $this->lawyer->lawyer_ai_avatar_animations = "";
        $this->lawyer->save();
    }
}
