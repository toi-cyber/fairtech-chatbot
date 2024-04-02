<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Resources\CompanyResource;
use App\Http\Resources\SimpleResource;
use App\Http\Resources\AppErrorResource;
use App\Utils\AppConstants;
use App\Utils\TableConstants;
use App\Repositories\Base\CompanyRepositoryInterface;

class CompanyController extends Controller
{

    private $companyRepository;

    public function __construct(
        CompanyRepositoryInterface $companyRepository
    ) {
        $this->companyRepository = $companyRepository;
    }

    public function getCompanyInfoByPath(Request $request)
    {
        if (!$request->has(TableConstants::KEY_COMPANIES_UNIQ_CODE)) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => '法律事務所コードが空であるため、処理に失敗しました。'
                ]
            );
        }

        $company = $this->companyRepository->getCompanyInfoByPath($request->input(TableConstants::KEY_COMPANIES_UNIQ_CODE));

        if (empty($company)) {
            return new SimpleResource([
                'company' => [
                    TableConstants::KEY_COMPANIES_COMPANY_NAME => ''
                ]
            ]);
        } else {
            return new CompanyResource($company);
        }
    }


    /**
     * 早期是使用id进行CRUD操作
     * 现已改成使用company_id进行CRUD操作
     * 由于早期接口是使用的id，所以请求里传过来的key为"id",为了减少前端的修改。
     * 这里的KEY_PRIMARY_ID虽然表面上是ID
     * 实际上在后续的处理中已经当作company_id来处理了。
     */
    public function getCompanyInfoById(Request $request)
    {

        if (!$request->has(TableConstants::KEY_PRIMARY_ID)) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => '法律事務所IDが空であるため、法律事務所情報取得処理に失敗しました。'
                ]
            );
        }

        $company = $this->companyRepository->getCompanyInfoById($request->input(TableConstants::KEY_PRIMARY_ID));

        if (empty($company)) {
            return new AppErrorResource([
                AppConstants::RES_JSON_KEY_MSG => '法律事務所が見つかりませんでした。',
            ]);
        } else {
            return new CompanyResource($company);
        }
    }
    public function update(Request $request, $company_id)
    {
        $result = $this->companyRepository->getIdByCompanyId($company_id);
        if (isset($result['error'])) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => $result['error']
                ]
            );
        }
        $id = $result['data'];

        $request->validate(
            [
                TableConstants::KEY_COMPANIES_COMPANY_NAME => 'sometimes|max:255|string',
                TableConstants::KEY_COMPANIES_COMPANY_DESCRIPTION => 'sometimes|max:255',
                TableConstants::KEY_COMPANIES_UNIQ_CODE => 'sometimes|max:20|regex:/^[a-zA-Z0-9]+$/|unique:companies,uniq_code,' . $id,
                TableConstants::KEY_COMPANY_URL => 'sometimes|max:100|string',
                TableConstants::KEY_COMPANY_ADDRESS => 'sometimes|max:70|string',
                TableConstants::KEY_COMPANY_TEL_NUM => 'sometimes|max:20|string',
            ],
            [
                TableConstants::KEY_COMPANIES_UNIQ_CODE . ".regex" => ":attributeには、有効な英数字の文字列を指定してください"
            ],
            [
                TableConstants::KEY_COMPANIES_COMPANY_NAME => "法律事務所名",
                TableConstants::KEY_COMPANIES_UNIQ_CODE => "法律事務所コード",
                TableConstants::KEY_COMPANY_URL => 'ページURL',
                TableConstants::KEY_COMPANY_ADDRESS => '事務所所在地',
                TableConstants::KEY_COMPANY_TEL_NUM => '電話番号',
                TableConstants::KEY_COMPANIES_COMPANY_DESCRIPTION =>'事務所紹介'
            ]
        );

        $result = $this->companyRepository->update($request, $company_id);

        if (isset($result['error'])) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => $result['error']
                ]
            );
        }

        return new SimpleResource([AppConstants::RES_JSON_KEY_MSG => $result['message']]);
    }
}
