<?php

namespace App\Services;


use App\Utils\AppConstants;
use Illuminate\Http\UploadedFile;

class FileService
{

    public function makeTempFileForLocalFile(
      $filePath,
      $extension,
      $destinationPath = '/tmp/uploads/'
    ) {
        $fileName = date('YmdHis').rand(1000, 9999).'.'.$extension;

        copy($filePath, $destinationPath.$fileName);
        \LogService::outDebugLog(
          'ローカルファイルを一時フォルダに移動しました。',
          [
            '一時フォルダパス' => $destinationPath.$fileName,
          ]
        );

        return $destinationPath.$fileName;
    }

    public function makeTempFileForUploadFile(
      UploadedFile $file,
      $extension = null,
      $destinationPath = '/tmp/uploads/'
    ) {
        if (empty($extension)) {
            $extension = $file->getClientOriginalExtension();
        }
        $fileName = date('YmdHis').rand(1000, 9999).$extension;

        $file->move(
          $destinationPath,
          $fileName
        );
        \LogService::outDebugLog(
          'アップロードファイルを一時フォルダに移動しました。',
          [
            '一時フォルダパス' => $destinationPath.$fileName,
          ]
        );

        return $destinationPath.$fileName;
    }

    public function convertFileEncoding(
      $tempFileName,
      $fromEncoding = 'SJIS-win',
      $toEncoding = 'UTF-8'
    ) {
        $data = file_get_contents($tempFileName);
        if ($fromEncoding !== $toEncoding) {
            $data = mb_convert_encoding($data, $toEncoding, $fromEncoding);
        }
        // 一時ファイルの作成
        $temp = tmpfile();
        // 一時ファイル書き込み
        fwrite($temp, $data);
        // ファイルポインタの位置を先頭に
        rewind($temp);
        \LogService::outDebugLog(
          'ファイルの文字コード変換が完了しました。',
          [
            '文字コード変換' => $fromEncoding.' => '.$toEncoding,
          ]
        );

        return $temp;
    }

    public function convertFileContentsEncoding(
      $contents,
      $fromEncoding = 'SJIS-win',
      $toEncoding = 'UTF-8'
    ) {
        if ($fromEncoding !== $toEncoding) {
            $contents = mb_convert_encoding(
              $contents,
              $toEncoding,
              $fromEncoding
            );
        }
        // 一時ファイルの作成
        $temp = tmpfile();
        // 一時ファイル書き込み
        fwrite($temp, $contents);
        // ファイルポインタの位置を先頭に
        rewind($temp);
        \LogService::outDebugLog(
          'ファイルの文字コード変換が完了しました。',
          [
            '文字コード変換' => $fromEncoding.' => '.$toEncoding,
          ]
        );

        return $temp;
    }

    public function getSplFile($filePath)
    {
        // メタデータからファイルパスを取得して読み込み
        $meta = stream_get_meta_data($filePath);
        // ファイルの読み込み
        $file = new \SplFileObject(
          $meta['uri']
        );

        $file->setFlags(
          \SplFileObject::READ_AHEAD |       // 先読み/巻き戻しで読み出す。
          \SplFileObject::SKIP_EMPTY |         // 空行は読み飛ばす
          \SplFileObject::DROP_NEW_LINE    // 行末の改行を読み飛ばす
        );

        return $file;
    }

    public function makeSimpleTxt(
      $data,
      $fileNameItem = null,
      $encode = 'UTF-8',
      $ext = '.txt'
    ) {
        $content  = $this->makeTxt($data, $encode);
        $filename = $this->getTxtName($fileNameItem, $ext);
        $headers  = $this->makeTxtHeader($filename);
        \LogService::outDebugLog(
          'ファイル準備完了。',
          [
            'ファイル名' => $filename,
          ]
        );

        return [
          AppConstants::FILE_KEY_CONTENTS => $content,
          AppConstants::FILE_KEY_HEADERS  => $headers,
        ];
    }

    public function makeTxt($content, $encode = null)
    {
        //        $content = str_replace(
        //          PHP_EOL,
        //          "\r\n",
        //          $data
        //        );

        if (!empty($encode) && $encode !== 'UTF-8') {
            $content = mb_convert_encoding($content, $encode, 'UTF-8');
            \LogService::outDebugLog(
              'ファイルの文字コード変換が完了しました。',
              [
                '文字コード変換' => 'UTF-8 => '.$encode,
              ]
            );
        }

        return $content;
    }

    public function getTxtName($fileNameItem, $ext = null)
    {
        $filename = date('YmdHis');

        if (!empty($fileNameItem)) {
            $filename .= '_'.$fileNameItem;
        }

        if (!empty($ext)) {
            $filename .= $ext;
        } else {
            $filename .= '.txt';
        }

        return $filename;
    }

    public function makeTxtHeader($filename)
    {
        $headers = [
          'Content-Type'        => 'text/plain',
          'Content-Disposition' => "attachment; filename=$filename",
        ];

        return $headers;
    }

    public function makeZipHeader($filename)
    {
        $headers = [
          'Content-Type'        => 'application/zip',
          'Content-Disposition' => "attachment; filename=$filename",
        ];

        return $headers;

    }
}