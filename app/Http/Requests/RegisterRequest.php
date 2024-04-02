<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\CustomEmailRule;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        \Log::debug(["user register request" => $this->all()]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            // 添加用户信息的验证规则
            'email' => [
                'required', 
                'string', 
                'email', 
                'max:255',
                new CustomEmailRule()],
            'password' => ['required', 'max:255', 'string', 'min:8'],
            'firstname' => ['required',  'max:255', 'string'],
            'lastname' => ['required',  'max:255', 'string'],
            'lawyer_gender' => ['required', 'in:F,M'],


            // 添加公司信息的验证规则
            'company_name' => ['required', 'string', 'max:255'],

            // 添加律师信息的验证规则
            'lawyer_job'    => ['required', 'string', 'max:255'],
            'lawyer_avatar' => ['sometimes', 'max:10240'],
            // 'lawyer_number' => ['required', 'numeric', 'digits_between:0,10'],
            'lawyer_url'    => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            // 添加用户信息的验证规则
            'email' => "メールアドレス",
            'password' => "パスワード",
            'firstname' => "名",
            'lastname' => "氏",
            'lawyer_gender' => "性別",


            // 添加公司信息的验证规则
            'company_name' => "法人名",

            // 添加律师信息的验证规则
            'lawyer_job'    => "役職",
            'lawyer_avatar' => "マイアイコン",
            // 'lawyer_number' => "法律業務資格者番号",
            'lawyer_url'    => "個人ページURL",
        ];
    }
}
