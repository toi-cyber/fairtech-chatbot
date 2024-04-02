<?php

namespace App\Repositories\Impl;

use App\Repositories\Base\BaseRepository;
use App\Repositories\Base\SubscriptionRepositoryInterface;
use App\Models\Subscription;
use App\Models\Plan;
use App\Utils\AppConstants;
use App\Utils\TableConstants;
use Stripe\StripeClient;

class SubscriptionRepository extends BaseRepository
implements SubscriptionRepositoryInterface
{
    public function init($key,$data)
    {
        $subscription = new Subscription();
        $this->simpleUpdateOrCreate($subscription,$key, $data, false);
    }

    public function updateBySession($data)
    {
        $subscription = Subscription::where(TableConstants::KEY_SUBSCRIPTIONS_SESSION_ID,$data[TableConstants::KEY_SUBSCRIPTIONS_SESSION_ID])
            ->orderBy(TableConstants::KEY_CREATED_AT, 'DESC')
            ->first();
        if(empty($subscription)){
            return;
        }

        $this->simpleUpdate($subscription, $data, false);
    }

    public function updateBySubId($data)
    {
        $subscription = Subscription::where(TableConstants::KEY_SUBSCRIPTIONS_SUBSCRIPTION_ID, $data[TableConstants::KEY_SUBSCRIPTIONS_SUBSCRIPTION_ID])
            ->orderBy(TableConstants::KEY_CREATED_AT, 'DESC')
            ->first();
        if(empty($subscription)){
            return;
        }

        $this->simpleUpdate($subscription, $data, false);
    }

    public function updateStatus($event_obj,$end_time)
    {
        $subscription = $event_obj['data']['object'];
        $pre_subscription = $event_obj['data']['previous_attributes'];

        //取消订阅时
        if ($subscription['cancel_at_period_end'] && !$pre_subscription["cancel_at_period_end"]) {
            // 订阅会在当前周期结束后自动取消，不再续订。
            Subscription::where(TableConstants::KEY_SUBSCRIPTIONS_SUBSCRIPTION_ID, $subscription['id'])->update(
                [
                    TableConstants::KEY_SUBSCRIPTIONS_STRIPE_STATUS => AppConstants::STRIPE_STATUS["canceled"],
                    TableConstants::KEY_SUBSCRIPTIONS_ENDS_AT =>  $end_time
                ]
            );
        }
        
        if (!$subscription['cancel_at_period_end'] && $pre_subscription["cancel_at_period_end"]) {
            // 订阅会在当前周期结束后继续订阅。
            Subscription::where(TableConstants::KEY_SUBSCRIPTIONS_SUBSCRIPTION_ID, $subscription['id'])->update(
                [TableConstants::KEY_SUBSCRIPTIONS_STRIPE_STATUS => AppConstants::STRIPE_STATUS["active"],]
            );
        }
    }

    public function getSubscribedByUserId($user_id)
    {
        $sub = Subscription::where(TableConstants::KEY_SUBSCRIPTIONS_USER_ID, $user_id)
        ->where(TableConstants::KEY_SUBSCRIPTIONS_STRIPE_STATUS, AppConstants::STRIPE_STATUS["active"])
        ->first();
        
        if(empty($sub)){
            $sub = Subscription::where(TableConstants::KEY_SUBSCRIPTIONS_USER_ID, $user_id)
                ->where(TableConstants::KEY_SUBSCRIPTIONS_STRIPE_STATUS, AppConstants::STRIPE_STATUS['canceled'])
                ->where(TableConstants::KEY_SUBSCRIPTIONS_ENDS_AT, '>=', date('Y-m-d H:i:s'))->first();
        }

        return $sub;
    }

    public function createFreeSubscription($user_id){
        $sub = Subscription::where(TableConstants::KEY_SUBSCRIPTIONS_USER_ID, $user_id)->get();

        if(count($sub) > 0){
            return ["error" => "無料プランはすでに体験中です。"];
        }

        $date = date('Y-m-d', strtotime('+7 days'));

        $free_plan = Plan::where("type", 'free')->first();

        Subscription::create([
            TableConstants::KEY_SUBSCRIPTIONS_USER_ID  => $user_id,
            TableConstants::KEY_SUBSCRIPTIONS_NAME  => $free_plan->name,
            TableConstants::KEY_SUBSCRIPTIONS_SUBSCRIPTION_ID => "sub_free".$user_id,
            TableConstants::KEY_SUBSCRIPTIONS_STRIPE_STATUS => AppConstants::STRIPE_STATUS["canceled"],
            TableConstants::KEY_SUBSCRIPTIONS_PLAN_ID  => $free_plan->id,
            TableConstants::KEY_SUBSCRIPTIONS_QUANTITY => AppConstants::SUBSCRIPTION_QUANTITY,
            TableConstants::KEY_SUBSCRIPTIONS_ENDS_AT =>  $date,
            TableConstants::KEY_SUBSCRIPTIONS_TRIAL_ENDS_AT  =>  $date
        ]);
    }

    public function createFreeSubByLogin($user_id)
    {
        $free_plan = Plan::where("type", 'free')->first();
        $day = $free_plan->period;

        $sub = Subscription::where(TableConstants::KEY_SUBSCRIPTIONS_USER_ID, $user_id)->get();
        if (count($sub) == 0) {
            $dateTime = new \DateTime();  // 获取当前的日期和时间
            if (ctype_digit($day)) {
                $dateTime->modify('+' . $day . ' days');  // 添加指定的天数
                $date = $dateTime->format('Y-m-d H:i:s');  // 转换为你需要的格式
            } else {
                $dateTime->modify('+7 days');  
                $date = $dateTime->format('Y-m-d H:i:s');  
            }

            Subscription::create([
                TableConstants::KEY_SUBSCRIPTIONS_USER_ID => $user_id,
                TableConstants::KEY_SUBSCRIPTIONS_NAME => $free_plan->name,
                TableConstants::KEY_SUBSCRIPTIONS_SUBSCRIPTION_ID => "sub_free" . $user_id,
                TableConstants::KEY_SUBSCRIPTIONS_STRIPE_STATUS => AppConstants::STRIPE_STATUS["canceled"],
                TableConstants::KEY_SUBSCRIPTIONS_PLAN_ID => $free_plan->id,
                TableConstants::KEY_SUBSCRIPTIONS_QUANTITY => AppConstants::SUBSCRIPTION_QUANTITY,
                TableConstants::KEY_SUBSCRIPTIONS_TRIAL_ENDS_AT =>  $date,
                TableConstants::KEY_SUBSCRIPTIONS_ENDS_AT =>  $date
            ]);
        }
    }

    public function isAutoSubscribed($user_id){
        $sub = Subscription::where(TableConstants::KEY_SUBSCRIPTIONS_USER_ID, $user_id)
            ->where(TableConstants::KEY_SUBSCRIPTIONS_STRIPE_STATUS, AppConstants::STRIPE_STATUS["active"])
            ->first();

        if (empty($sub)) {
            return false;
        }else{
            return true;
        }
    }

    public function cancelAutoSubscribed($user_id){
        $sub = Subscription::where('user_id', $user_id)
            ->where(TableConstants::KEY_SUBSCRIPTIONS_STRIPE_STATUS, AppConstants::STRIPE_STATUS["active"])
            ->first();

        $subscription_id = $sub->subscription_id;
        $stripe = new StripeClient(config('services.stripe.secret'));
        $subscription = $stripe->subscriptions->retrieve($subscription_id, []);

        // 取消订阅
        $sub_obj=$subscription->cancel();
        if($sub_obj->status == AppConstants::STRIPE_STATUS["canceled"]){
            $sub->update([
                TableConstants::KEY_SUBSCRIPTIONS_STRIPE_STATUS => AppConstants::STRIPE_STATUS["canceled"],
                TableConstants::KEY_SUBSCRIPTIONS_ENDS_AT =>  null
            ]);
            return true;
        }else{
            return false;
        }
    }
}
