<?php

namespace App\Repositories\Base;


interface CompanyRepositoryInterface
{
    //更新公司信息
    public function update($request, $company_id);
    //通过公司唯一code得到公司对象
    public function getCompanyInfoByPath($uniq_code);
    //通过公司company_id得到公司对象
    public function getCompanyInfoById($company_id);
    //获得公司company_id得到所有的律师
    public function getLawyersByCompanyId($company_id, $is_verified);
    //获得公司的id，通过company_id
    public function getIdByCompanyId($company_id);
    //获得公司的company_id，通过公司唯一code
    public function getCompanyIdBycode($uniq_code);
    //创建一个公司
    public function createCompany($attribute);
}
