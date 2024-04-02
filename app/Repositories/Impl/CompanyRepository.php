<?php

namespace App\Repositories\Impl;

use App\Models\Company;
use App\Repositories\Base\BaseRepository;
use App\Repositories\Base\CompanyRepositoryInterface;
use App\Utils\TableConstants;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CompanyRepository extends BaseRepository
implements CompanyRepositoryInterface
{


    public function getCompanyInfoById($company_id)
    {
        $company = Company::where(TableConstants::KEY_COMPANIES_COMPANY_ID, $company_id)->first();
        return $company;
    }

    public function getCompanyInfoByPath($uniq_code)
    {
        $company = Company::where(TableConstants::KEY_COMPANIES_UNIQ_CODE, $uniq_code)->first();
        return $company;
    }

    public function update($request, $company_id)
    {
        $data = [];
        $companyModel = Company::where(TableConstants::KEY_COMPANIES_COMPANY_ID, $company_id)->first();

        if (empty($companyModel)) {
            return ["error" => "事務所情報が見つかりませんでした。"];
        }

        //判断有没有更新图片
        if (!$request->filled(TableConstants::KEY_COMPANIES_COMPANY_LOGO)) {
            if ($request->hasfile(TableConstants::KEY_COMPANIES_COMPANY_LOGO)) {
                $path = Storage::disk('public')->putFile('company-logo', $request->file(TableConstants::KEY_COMPANIES_COMPANY_LOGO));
                if (!$path) {
                    return ["error" => "法律事務所ロゴのアップロードに失敗しました。"];
                }
            } else {
                $path = "";
            }
            $data[TableConstants::KEY_COMPANIES_COMPANY_LOGO] = $path;
        }

        $columns = [
            TableConstants::KEY_COMPANIES_UNIQ_CODE,
            TableConstants::KEY_COMPANIES_COMPANY_DESCRIPTION,
            TableConstants::KEY_COMPANIES_COMPANY_NAME,
            TableConstants::KEY_COMPANY_URL,
            TableConstants::KEY_COMPANY_ADDRESS,
            TableConstants::KEY_COMPANY_TEL_NUM,
        ];

        foreach ($columns as $column) {
            if ($request->filled($column)) {
                $data[$column] = $request->input($column);
            }
        }

        \Log::debug(["request"=>$request->all()]);
        \Log::debug("data:" . json_encode($data));

        $is_success = $companyModel->update($data);

        if (!$is_success) {
            return ["error" => "更新処理に失敗しました。"];
        }

        return ["message" => "事務所情報を更新しました。"];
    }

    public function getLawyersByCompanyId($company_id, $is_verified)
    {
        $company = Company::where(TableConstants::KEY_COMPANIES_COMPANY_ID, $company_id)->first();

        if (empty($company)) {
            return ["error" => "事務所情報が見つかりませんでした。"];
        }

        if($is_verified){
            $lawyers = $company->lawyers()->whereNotNull(TableConstants::KEY_LAWYERS_VERIFIED_AT)->get();
        }else{
            $lawyers = $company->lawyers;
        }

        return $lawyers;
    }

    public function getIdByCompanyId($company_id)
    {
        $company = Company::where(TableConstants::KEY_COMPANY_ID, $company_id)->first();
        if (empty($company)) {
            return ["error" => "事務所情報が見つかりませんでした。"];
        }
        return ["data" => $company[TableConstants::KEY_PRIMARY_ID]];
        // return $company;
    }

    public function getCompanyIdByCode($uniq_code){
        $company = Company::where(TableConstants::KEY_COMPANIES_UNIQ_CODE, $uniq_code)->first();
        if (empty($company)) {
            return ["error" => "事務所情報が見つかりませんでした。"];
        }
        return ["data" => $company[TableConstants::KEY_COMPANIES_COMPANY_ID]];
    }

    public function getCompanyById($company_id){
        $company = Company::where(TableConstants::KEY_COMPANY_ID, $company_id)->first();
        if (empty($company)) {
            return ["error" => "事務所情報が見つかりませんでした。"];
        }
        return $company;
    }

    public function createCompany($company_attributes)
    {
        $cnt = Company::where(TableConstants::KEY_COMPANIES_COMPANY_ID, $company_attributes[TableConstants::KEY_COMPANIES_COMPANY_ID])
        ->orWhere(TableConstants::KEY_COMPANIES_UNIQ_CODE, $company_attributes[TableConstants::KEY_COMPANIES_UNIQ_CODE])
        ->count();

        if($cnt > 0){
            $company_id = "";
            $company_uniq_code = "";
            while ($company_id == "") {
                $id = "C-" . substr((string) Str::uuid(), 0, 13);
                $uniq_code = str_replace('-', '', $id);
                $cnt = Company::where(TableConstants::KEY_COMPANIES_COMPANY_ID, $id)
                ->orWhere(TableConstants::KEY_COMPANIES_UNIQ_CODE, $uniq_code)
                ->count();
                if ($cnt == 0) {
                    $company_id = $id;
                    $company_uniq_code = $uniq_code;
                }
            }
            $company_attributes[TableConstants::KEY_COMPANIES_COMPANY_ID] = $company_id;
            $company_attributes[TableConstants::KEY_COMPANIES_UNIQ_CODE] = $company_uniq_code;
        }

        $company = new Company();
        $this->simpleCreate($company, $company_attributes);

        return $company;
    }
}
