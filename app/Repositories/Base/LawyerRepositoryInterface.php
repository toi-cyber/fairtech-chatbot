<?php

namespace App\Repositories\Base;


interface LawyerRepositoryInterface
{
    //通过公司的company_id和律师lawyer_id获取律师对象
    public function getLawyerByIdAndCompanyId($lawyer_id, $company_id);
    //创建一个律师
    public function store($request, $company_id);
    //更新一个律师
    public function update($request, $company_id);
    //删除一个律师
    public function destroy($lawyer_id);
    //获得律师ID通过user Email
    public function getLawyerIdByUserId($user_id);
    //获取所有的律师
    public function getAllLawyers($request);

    public function checkLawyerDeletionStatus($lawyer_id);

    public function createLawyer($attribute);
}
