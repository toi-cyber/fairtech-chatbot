<?php

namespace App\Http\Requests;

use App\Utils\TableConstants;

use Illuminate\Foundation\Http\FormRequest;

class LawyerUpdateRequest extends FormRequest
{
    protected const LAWYER_INFO = "lawyer_info.";
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        $lawyer_info = $this->input('lawyerinfo');
        $lawyer_info = ['lawyer_info'=> json_decode($lawyer_info, true)];

        $this->merge($lawyer_info);

        // \Log::debug(["request data" => $this->all()]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            TableConstants::KEY_LAWYERS_LAWYER_AVATAR =>'sometimes|max:10240',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_ID => 'required|max:255|string',
            self::LAWYER_INFO . "verified_status" => 'required|in:public,private',
            self::LAWYER_INFO . "lawyer_lastname" => 'sometimes|max:255|string',
            self::LAWYER_INFO . "lawyer_firstname" => 'sometimes|max:255|string',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_INTRO => 'sometimes|max:100',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_JOB => 'sometimes|max:255',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_JOB_TITLE => 'sometimes|max:255',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_GENDER => 'required|in:F,M',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_PLAN => 'sometimes|max:255',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_NUMBER=> 'sometimes|max:255',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_URL=> 'sometimes|max:255',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_PHONE=> 'sometimes|max:255',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_LINE=> 'sometimes|max:255',
        ];
    }

    public function attributes(): array
    {
        return [
            TableConstants::KEY_LAWYERS_LAWYER_AVATAR => 'AI アバター',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_ID => '法律業務資格者ID',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_NAME => '法律業務資格者名',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_INTRO => '自己紹介',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_JOB => '役職',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_GENDER => '性別',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_PLAN => 'プラン',
            // self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_NUMBER => '法律業務資格者番号',
            self::LAWYER_INFO . TableConstants::KEY_LAWYERS_LAWYER_URL => '個人ページURL',
        ];
    }
}