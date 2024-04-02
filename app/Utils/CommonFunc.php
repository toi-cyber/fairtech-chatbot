<?php

namespace App\Utils;


use App\Exceptions\AppException;
use Exception;
use Illuminate\Support\Str;

class CommonFunc
{

    public static function getStrDateYM($year, $month)
    {
        return $year.'/'.str_pad($month, 2, '0', STR_PAD_LEFT);
    }

    public static function formatPost($post)
    {

        $newpost = $post;
        if (strlen($post) == 7) {
            preg_match("/(.{3})(.{4})/", $post, $match);
            $newpost = $match[1]."-".$match[2];
        }

        return $newpost;
    }

    public static function mb_str_pad(
      $input,
      $pad_length,
      $pad_string = " ",
      $pad_style = STR_PAD_RIGHT,
      $encoding = "SJIS"
    ) {
        //        $mb_pad_length = strlen(mb_convert_encoding($input, 'SJIS', 'UTF-8'))
        //                         - mb_strlen($input, $encoding)
        //                         + $pad_length;
        $mb_pad_length = strlen($input) - strlen(
            mb_convert_encoding($input, $encoding, 'UTF-8')
          ) + $pad_length;

        return str_pad($input, $mb_pad_length, $pad_string, $pad_style);
    }

    public static function makeWSearchWord(
      $org,
      $inset,
      $prefix = "",
      $suffix = ""
    ) {
        $arrTemp = CommonFunc::mb_str_split(
          $org
        );

        return $prefix.implode(
            $inset,
            $arrTemp
          ).$suffix;
    }

    public static function mb_str_split(
      $inStr,
      $length = 1,
      $encoding = "UTF-8"
    ) {
        $outArray = [];

        // パラメータチェック
        if ($length < 1) {
            return false;
        }

        for (
          $offset = 0; $offset < mb_strlen($inStr, $encoding);
          $offset += $length
        ) {
            $outArray[] = mb_substr($inStr, $offset, $length);
        }

        return $outArray;
    }

    public static function findNum($str = '')
    {
        $str = trim($str);
        if (empty($str)) {
            return '';
        }
        $result = '';
        for ($i = 0; $i < strlen($str); $i++) {
            if (is_numeric($str[$i])) {
                $result .= $str[$i];
            }
        }

        return $result;
    }

    public static function mb_substr_replace(
      $string,
      $replacement,
      $start,
      $length
    ) {
        return mb_substr($string, 0, $start).$replacement.mb_substr(
            $string,
            $start + $length
          );
    }

    public static function getFiscalYear()
    {
        return date('Y', strtotime('first day of -3 month'));
    }

    public static function makePanoramaUrl($id)
    {
        return 'http://'.$_SERVER['HTTP_HOST'].'/api/v1/panorama/'.$id;
    }

    public static function getFileHashName($ext)
    {
        return Str::random(40).$ext;
    }

    public static function toSeirekiYYYYMMDD($yymmdd)
    {
        //年月日を文字列として結合
        $yy = intval(substr($yymmdd, 0, 2));
        $md = substr($yymmdd, 2);

        $yyyymm = date('Ym');

        if ($yyyymm <= "191207") {
            // $gg = "明治";
            $gg = 1;
            //            $yyyy = $yy + 1867;
        } elseif ($yyyymm >= "191207" && $yyyymm <= "192612") {
            //            $gg = "大正";
            $gg = 2;
            //            $yyyy = $yy + 1911;
        } elseif ($yyyymm >= "192612" && $yyyymm <= "198901") {
            //            $gg = "昭和";
            $gg = 3;
            //            $yyyy = $yy + 1925;
        } elseif ($yyyymm >= "198901" && $yyyymm <= "201904") {
            //            $gg = "平成";
            $gg = 4;
            //            $yyyy = $yy + 1988;
        } elseif ($yyyymm >= "201905") {
            //            $gg = "令和";
            $gg = 5;
            //            $yyyy = $yy + 2018;
        }

        $yyyy = $yy + AppConstants::JP_YEAR_INT[$gg];
        if ($yyyy.$md <= date('Ymd')) {
            return $yyyy.$md;
        } else {
            // 前元号
            return ($yy + AppConstants::JP_YEAR_INT[$gg - 1]).$md;
        }
    }

    public static function sortInputFiles($files)
    {
        return collect($files)->sortBy(
          function ($item, $key) {
              return $item->getClientOriginalName();
          }
        );
    }

    public static function containsKeywords($subject, $keywords)
    {
        foreach ($keywords as $keyword) {
            if (mb_strpos($subject, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }

    public static function containsAllKeywords($subject, $keywords)
    {
        foreach ($keywords as $keyword) {
            if (mb_strpos($subject, $keyword) === false) {
                return false;
            }
        }

        return true;
    }

    public static function
    request_post(
      $url = '',
      $param = '',
      $headers = null
    ) {
        if (empty($url) || empty($param)) {
            return false;
        }

        $postUrl  = $url;
        $curlPost = $param;
        // 初始化curl
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $postUrl);
        if (!empty($headers)) {
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        }
        curl_setopt($curl, CURLOPT_HEADER, 0);
        // 要求结果为字符串且输出到屏幕上
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        // post提交方式
        curl_setopt($curl, CURLOPT_POST, 1);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $curlPost);
        // 运行curl
        $data     = curl_exec($curl);
        $instance = new static;
        $instance->resolveCurlResult($curl, $data);
        curl_close($curl);

        return $data;
    }

    public static function
    request_patch(
      $url = '',
      $param = '',
      $headers = null
    ) {
        if (empty($url) || empty($param)) {
            return false;
        }

        $patchUrl  = $url;
        $curlParam = $param;
        // 初始化curl
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $patchUrl);
        if (!empty($headers)) {
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        }
        curl_setopt($curl, CURLOPT_HEADER, 0);
        // 要求结果为字符串且输出到屏幕上
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PATCH");
        curl_setopt($curl, CURLOPT_POSTFIELDS, $curlParam);
        // 运行curl
        $data     = curl_exec($curl);
        $instance = new static;
        $instance->resolveCurlResult($curl, $data);
        curl_close($curl);

        return $data;
    }

    public static function
    request_delete(
      $url = '',
      $headers = null
    ) {
        if (empty($url)) {
            return false;
        }

        $deleteUrl = $url;
        // 初始化curl
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $deleteUrl);
        if (!empty($headers)) {
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        }
        curl_setopt($curl, CURLOPT_HEADER, 0);
        // 要求结果为字符串且输出到屏幕上
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "DELETE");
        // 运行curl
        $data     = curl_exec($curl);
        $instance = new static;
        $instance->resolveCurlResult($curl, $data);
        curl_close($curl);

        return $data;
    }

    public static function
    request_put(
      $url = '',
      $param = '',
      $headers = null
    ) {
        if (empty($url) || empty($param)) {
            return false;
        }

        $putUrl    = $url;
        $curlParam = $param;
        // 初始化curl
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $putUrl);
        if (!empty($headers)) {
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        }
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
        curl_setopt($curl, CURLOPT_POSTFIELDS, $curlParam);
        // 运行curl
        $data     = curl_exec($curl);
        $instance = new static;
        $instance->resolveCurlResult($curl, $data);
        curl_close($curl);

        return $data;
    }

    private function resolveCurlResult($curl, $data)
    {
        if (curl_getinfo($curl, CURLINFO_HTTP_CODE)
            != ApiConstants::RES_JSON_STATUS_OK
        ) {
            $msg = 'AI処理でエラーが発生しました。';
            \LogService::outErrorLog(
              $msg,
              [
                'code' => curl_getinfo($curl, CURLINFO_HTTP_CODE),
                'body' => $data,
              ]
            );

            throw new AppException(
              AppConstants::RES_APP_ERROR_CODE_INPUT_ERROR,
              $msg
            );
        }
    }

    public static function
    request_get(
      $url = '',
      $headers = null
    ) {
        if (empty($url)) {
            return false;
        }

        $getUrl = $url;
        // 初始化curl
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $getUrl);
        if (!empty($headers)) {
            curl_setopt($curl, CURLOPT_HTTPHEADER, $headers);
        }
        curl_setopt($curl, CURLOPT_HEADER, 0);
        // 要求结果为字符串且输出到屏幕上
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        // 运行curl
        $data     = curl_exec($curl);
        $instance = new static;

        try {
            $instance->resolveCurlResult($curl, $data);
        } catch (Exception $e) {
            $data = false;
        }

        curl_close($curl);

        return $data;
    }

    public static function checkRtspStream($url)
    {
        $ffprobeLocation = exec('which ffprobe');
        $ffprobe         = \FFMpeg\FFProbe::create(
          [
            'ffprobe.binaries' => $ffprobeLocation,
          ]
        );

        try {
            return $ffprobe->streams($url)->count() > 0;
        } catch (Exception $e) {
            // complete invalid data
            return false;
        }
    }

    public static function daysBetween($dateFrom, $dateTo = null)
    {
        if (empty($dateTo)) {
            $dateTo = date("Y-m-d");
        }
        $d1 = strtotime($dateFrom);
        $d2 = strtotime($dateTo);

        return round(($d2 - $d1) / 3600 / 24);
    }

    public static function minsBetween($dateFrom, $dateTo = null)
    {
        if (empty($dateTo)) {
            $dateTo = date("Y-m-d H:i:s");
        }
        $d1 = strtotime($dateFrom);
        $d2 = strtotime($dateTo);

        return round(($d2 - $d1) / 60);
    }

    public static function dateToRfc3339($strDate)
    {
        $dateTime = new \DateTime($strDate);
        $strTemp  = $dateTime->setTimezone(new \DateTimeZone('UTC'))->format(
          DATE_RFC3339
        );

        return str_replace('+00:00', 'Z', $strTemp);
    }

    public static function rfc3339ToDateString($strRfc3339)
    {
        if ($index = strpos($strRfc3339, '.')) {
            $temp = substr_replace($strRfc3339, '', $index);

            if (strpos($temp, 'Z') !== strlen($temp) - 1) {
                $temp .= 'Z';
            }
        } else {
            $temp = $strRfc3339;
        }

        return date('Y-m-d H:i:s', strtotime($temp));
    }

    public static function getFileContentsWithoutSSL($url)
    {
        $arrContextOptions = [
          'ssl' => [
            'verify_peer'      => false,
            'verify_peer_name' => false,
          ],
        ];

        return file_get_contents(
          $url,
          false,
          stream_context_create($arrContextOptions)
        );
    }

    public static function udate($format = 'u', $utimestamp = null)
    {
        if (is_null($utimestamp)) {
            $utimestamp = microtime(true);
        }
        $timestamp    = floor($utimestamp);
        $milliseconds = round(
          ($utimestamp - $timestamp) * 1000000
        );//改这里的数值控制毫秒位数

        return date(
          preg_replace('`(?<!\\\\)u`', $milliseconds, $format),
          $timestamp
        );
    }

    public static function milliseconds($format = 'u', $utimestamp = null)
    {
        if (is_null($utimestamp)) {
            $utimestamp = microtime(true);
        }
        $timestamp    = floor($utimestamp);
        $milliseconds = round(
          ($utimestamp - $timestamp) * 1000000
        );//改这里的数值控制毫秒位数

        return $milliseconds;
    }

    //将字符串"true"转换为true，其它全部转为false
    public static function convertToBoolean($value)
    {
        return $value === "true" ? true : false;
    }
}