<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Base\PlanRepositoryInterface;
use App\Http\Resources\PlansResource;
use App\Http\Resources\AppErrorResource;
use App\Utils\AppConstants;


class PlanController extends Controller
{
    private $planRepository;

    public function __construct(
        PlanRepositoryInterface $planRepository
    ) {
        $this->planRepository = $planRepository;
    }

    public function getPlans(){
        $plans=$this->planRepository->getPlans();

        return new PlansResource(
            $plans
        );
    }

    public function getPlansByType($type){
        $plans = $this->planRepository->getPlansByType($type);

        if ($plans->count() === 0) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => 'プラン存在しないため、支払処理が失敗しました。'
                ]
            );
        }

        return new PlansResource(
            $plans
        );
    }
}
