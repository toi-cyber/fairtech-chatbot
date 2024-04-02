<?php

namespace App\Repositories\Base;


interface PlanRepositoryInterface
{
    public function getplans();
    public function getPlansByType($type);
    public function getPlanDetailByPriceId($plan_id);
}
