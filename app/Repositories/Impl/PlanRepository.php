<?php

namespace App\Repositories\Impl;

use App\Repositories\Base\BaseRepository;
use App\Repositories\Base\PlanRepositoryInterface;
use App\Models\Plan;

class PlanRepository extends BaseRepository
implements PlanRepositoryInterface
{
    public function getplans(){
        $plans = Plan::all();

        return $plans;
    }

    public function getPlansByType($type){
        $plans = Plan::where('type', $type)->get();
        return $plans;
    }

    public function getPlanDetailByPriceId($plan_id){
        $plans = Plan::where('id', $plan_id)->first();
        return $plans;
    }
}