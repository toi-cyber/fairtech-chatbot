<?php

namespace App\Utils;


class AppMessages extends CommonConsts
{
    public static function getErrorMsg($error_code)
    {
        $errors = [
            "E001" => "法律事務所コードが空であるため、法律事務所情報取得処理に失敗しました。",
        ];
        foreach ($errors as $key => $value) {
            if ($key === $error_code) {
                return $key . ":" . $value;
            }
        }

        return "";
    }
}