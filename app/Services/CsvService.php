<?php

namespace App\Services;


use App\Exceptions\AppException;
use App\Utils\AppConstants;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;

class CsvService extends FileService
{

    public function getSplCsvFile($filePath, $delimiter = null)
    {
        // メタデータからファイルパスを取得して読み込み
        $meta = stream_get_meta_data($filePath);
        // ファイルの読み込み
        $file = new \SplFileObject(
          $meta['uri']
        //          $filePath
        );

        $file->setFlags(
          \SplFileObject::READ_CSV |           // CSV 列として行を読み込む
          \SplFileObject::READ_AHEAD |       // 先読み/巻き戻しで読み出す。
          \SplFileObject::SKIP_EMPTY |         // 空行は読み飛ばす
          \SplFileObject::DROP_NEW_LINE    // 行末の改行を読み飛ばす
        );

        if ($delimiter !== null) {
            $file->setCsvControl($delimiter);
        }

        return $file;
    }

    public function makeSimpleCsv(
      $header,
      $data,
      $footer = null,
      $fileNameItem = null,
      $encode = 'SJIS-win'
    ) {
        $csv      = $this->makeCsv($header, $data, $footer, $encode);
        $filename = $this->getCsvName($fileNameItem);
        $headers  = $this->makeCsvHeader($filename);
        \LogService::outDebugLog(
          'CSV出力処理完了。',
          [
            'CSVファイル名' => $filename,
          ]
        );

        return [
          AppConstants::CSV_KEY_CONTENTS => $csv,
          AppConstants::CSV_KEY_HEADERS  => $headers,
        ];
    }

    public function makeCsv($header, $data, $footer = null, $encode = null)
    {
        //            if (count($header) > 0) {
        array_unshift($data, $header);
        //            }
        $stream = fopen('php://temp', 'r+b');
        foreach ($data as $row) {
            fputcsv($stream, (array)$row);
        }

        if (!empty($footer)) {
            fputcsv($stream, (array)$footer);
        }
        rewind($stream);
        $csv = str_replace(
          PHP_EOL,
          "\r\n",
          stream_get_contents($stream)
        );
        \LogService::outDebugLog(
          'CSVファイルの組み立てが完了しました。'
        );

        if (!empty($encode) && $encode !== 'UTF-8') {
            //            $csv = mb_convert_encoding($csv, 'SJIS-win', 'UTF-8');
            $csv = mb_convert_encoding($csv, $encode, 'UTF-8');
            \LogService::outDebugLog(
              'CSVファイルの文字コード変換が完了しました。',
              [
                '文字コード変換' => 'UTF-8 => '.$encode,
              ]
            );
        }

        return $csv;
    }

    public function getCsvName($fileNameItem)
    {
        $filename = date('YmdHis');

        if (!empty($fileNameItem)) {
            $filename .= '_'.$fileNameItem;
        }

        $filename .= '.csv';

        return $filename;

    }

    public function makeCsvHeader($filename)
    {
        $headers = [
          'Content-Type'        => 'text/csv',
          'Content-Disposition' => "attachment; filename=$filename",
        ];

        return $headers;

    }

    public function validateUploadedCsv($file)
    {
        // getting all of the post data
        $validateData = ['csvfile' => $file];

        // setting up rules
        $rules = ['csvfile' => 'required|mimes:csv,txt',];

        // doing the validation, passing post data, rules and the messages
        $validator = Validator::make($validateData, $rules);

        return $validator->fails();
    }

    public function makeTempFile(
      UploadedFile $file,
      $destinationPath = '/tmp/uploads/'
    ) {
        $extension = $file->getClientOriginalExtension();
        $fileName  = date('YmdHis').rand(1000, 9999).'.'.$extension;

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

    public function readCsv($filePath, $startRow = 1)
    {
        //--------------------------------------------------
        // ファイルの読み込み
        //--------------------------------------------------
        $csvdatas = [];
        $file     = $this->getSplCsvFile($filePath);

        $rowNo = 1;
        foreach ($file as $line) {
            if ($rowNo >= $startRow) {
                $csvdatas[] = $line;
            }

            $rowNo++;
        }
        //        fclose($temp);
        $file = null;
        \LogService::outDebugLog(
          'CSVファイルの読み込みが完了しました。',
          [
            'CSVファイルの行数' => count($csvdatas),
          ]
        );

        return $csvdatas;
    }

    public function readFile(
      $file,
      $msg = 'ファイル読み込みにエラーが発生しました。',
      $fromEncoding = 'SJIS-win',
      $toEncoding = 'UTF-8'
    ) {
        $tempFileName = $this->makeTempFile($file);
        $temp         = $this->convertFileEncoding(
          $tempFileName,
          $fromEncoding,
          $toEncoding
        );


        $tempDatas = $this->readCsv($temp);

        if (count($tempDatas) == 0) {
            \LogService::outErrorLog(
              $msg,
              [
                'ファイル名' => $file->getClientOriginalName(),
              ]
            );

            throw new AppException(
              AppConstants::RES_APP_ERROR_CODE_INPUT_ERROR,
              $msg
            );
        }

        return $tempDatas;
    }
}