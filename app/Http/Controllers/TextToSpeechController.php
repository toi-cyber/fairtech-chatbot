<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Cloud\TextToSpeech\V1\TextToSpeechClient;
use Google\Cloud\TextToSpeech\V1\AudioEncoding;
use Google\Cloud\TextToSpeech\V1\SynthesisInput;
use Google\Cloud\TextToSpeech\V1\VoiceSelectionParams;
use Google\Cloud\TextToSpeech\V1\AudioConfig;
use Google\Cloud\TextToSpeech\V1\SsmlVoiceGender;
use Illuminate\Support\Facades\Log;


class TextToSpeechController extends Controller
{
    public function convertTextToSpeech(Request $request)
    {
        // 将 API 密钥添加到环境变量中
        putenv('GOOGLE_APPLICATION_CREDENTIALS=legalai-custom-55ebf3a574a6.json');

        // 从请求中获取需要转换的文本(去除html标签)
        $text = strip_tags($request->input('text'));
        // 从请求中获取需要性别
        $gender = $request->input('gender');

        // 创建 TextToSpeechClient 实例
        $client = new TextToSpeechClient();

        // 设置输入文本
        $input = (new SynthesisInput())
            ->setText($text);

        $voice = new VoiceSelectionParams();

        // 语音配置
        $voiceParams = [
            'F' => [
                'name' => 'ja-JP-Neural2-B',
                'gender' => SsmlVoiceGender::FEMALE
            ],
            'M' => [
                'name' => 'ja-JP-Neural2-C',
                'gender' => SsmlVoiceGender::MALE
            ]
        ];

        $params = $voiceParams[$gender];

        $voice = (new VoiceSelectionParams())
            ->setLanguageCode('ja-JP')
            ->setName($params['name'])
            ->setSsmlGender($params['gender']);

        // 选择输出音频配置
        $audioConfig = (new AudioConfig())
            ->setAudioEncoding(AudioEncoding::MP3)
            ->setSpeakingRate(0.9);

        // 调用 textToSpeech 方法将文本转换为语音
        $response = $client->synthesizeSpeech($input, $voice, $audioConfig);

        // 得到音频二进制数据
        $audioContent = $response->getAudioContent();

        // 清理资源
        $client->close();

        // 返回的音频二进制数据
        // return response()->json([
        //   'audioContent' => base64_encode($audioContent)
        // ]);
        // return view('text_to_speech', [
        //   'audioContent' => $audioContent
        // ]);

        return response()->streamDownload(function () use ($audioContent) {
            echo $audioContent;
        }, 'output.mp3', ['Content-Type' => 'audio/mpeg']);
    }

    public function list_voices()
    {
        // 将 API 密钥添加到环境变量中
        putenv('GOOGLE_APPLICATION_CREDENTIALS=legalai-custom-55ebf3a574a6.json');

        // create client object
        $client = new TextToSpeechClient();

        // perform list voices request
        $response = $client->listVoices();
        $voices = $response->getVoices();

        foreach ($voices as $voice) {
            // display the voice's name. example: tpc-vocoded
            Log::debug('Name: ' . $voice->getName());

            // display the supported language codes for this voice. example: 'en-US'
            foreach ($voice->getLanguageCodes() as $languageCode) {
                Log::debug('Supported language: ' . $languageCode);
            }

            // SSML voice gender values from TextToSpeech\V1\SsmlVoiceGender
            $ssmlVoiceGender = [
                'SSML_VOICE_GENDER_UNSPECIFIED', 'MALE', 'FEMALE',
                'NEUTRAL'
            ];

            // display the SSML voice gender
            $gender = $voice->getSsmlGender();
            Log::debug('SSML voice gender: ' . $ssmlVoiceGender[$gender]);

            // display the natural hertz rate for this voice
            Log::debug('Natural Sample Rate Hertz: ' . $voice->getNaturalSampleRateHertz());
        }

        $client->close();
    }
}
