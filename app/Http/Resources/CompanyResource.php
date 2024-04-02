<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Utils\TableConstants;


class CompanyResource extends JsonResource
{


    /**
     * 「数据」包装器。
     *
     * @var string
     */
    public static $wrap = 'company';

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            TableConstants::KEY_PRIMARY_ID => $this[TableConstants::KEY_COMPANIES_COMPANY_ID],
            TableConstants::KEY_COMPANIES_COMPANY_NAME => $this[TableConstants::KEY_COMPANIES_COMPANY_NAME],
            TableConstants::KEY_COMPANIES_COMPANY_DESCRIPTION => $this[TableConstants::KEY_COMPANIES_COMPANY_DESCRIPTION],
            //将图片的绝对地址返回
            TableConstants::KEY_COMPANIES_COMPANY_LOGO => $this[TableConstants::KEY_COMPANIES_LOGO_URL],
            TableConstants::KEY_COMPANIES_UNIQ_CODE => $this[TableConstants::KEY_COMPANIES_UNIQ_CODE],
            TableConstants::KEY_COMPANY_URL => $this[TableConstants::KEY_COMPANY_URL],
            TableConstants::KEY_COMPANY_ADDRESS => $this[TableConstants::KEY_COMPANY_ADDRESS],
            TableConstants::KEY_COMPANY_TEL_NUM => $this[TableConstants::KEY_COMPANY_TEL_NUM],
        ];
    }

    public function with($request)
    {
        return [
            'status' => 1,
            'message' => 'success',
        ];
    }
}
