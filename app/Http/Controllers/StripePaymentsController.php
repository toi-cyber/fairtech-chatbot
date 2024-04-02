<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\StripeClient;
use Auth;
use App\Http\Resources\AppErrorResource;
use App\Repositories\Base\PlanRepositoryInterface;
use App\Repositories\Base\SubscriptionRepositoryInterface;
use App\Utils\AppConstants;
use App\Utils\TableConstants;
use App\Http\Resources\SimpleResource;
use League\CommonMark\Extension\Table\Table;
use Stripe\Webhook;

class StripePaymentsController extends Controller
{
    private $planRepository;
    private $subscriptionRepository;
    private $stripe;

    public function __construct(
        PlanRepositoryInterface $planRepository,
        SubscriptionRepositoryInterface $subscriptionRepository
    ) {
        $this->planRepository = $planRepository;
        $this->subscriptionRepository = $subscriptionRepository;
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

    public function createStripeSession(Request $request)
    {
        if (!$request->has("plan_id")) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => 'planIDが空であるため、支払処理が失敗しました。'
                ]
            );
        }

        $plan = $this->planRepository->getPlanDetailByPriceId($request->get("plan_id"));

        if (empty($plan)) {
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => 'プラン存在しないため、支払処理が失敗しました。'
                ]
            );
        }

        $user_id = Auth::user()->id;

        $subscription = $this->subscriptionRepository->getSubscribedByUserId($user_id);

        if(!empty($subscription) && $subscription->plan->type!=="free"){
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => 'すでにプランに加入済みです。プラン変更したい場合、「設定」画面から手続きしてください。',
                    "url" => "/users/setting"
                ]
            );
        }

        $metadata = [
            "plan_name"=>$plan->name,
            "plan_id" => $plan->id,
        ];

        if($plan->type == "free"){
            $result = $this->subscriptionRepository->createFreeSubscription($user_id);
            if (isset($result['error'])) {
                return new AppErrorResource(
                    [
                        AppConstants::RES_JSON_KEY_MSG => $result['error']
                    ]
                );
            }
            return New SimpleResource(
                [
                    "type"=>"free",
                    "url" => "/users/setting"
                ]
            );
        }

        $stripe = new StripeClient(config('services.stripe.secret'));
        $checkout = $stripe->checkout->sessions->create([
            'success_url' => $request->getSchemeAndHttpHost() . '/api/stripe/success?session_id={CHECKOUT_SESSION_ID}',
            // 'cancel_url' => '/#/users/setting',
            'line_items' => [
                [
                    'price' => $plan->stripe_price_id,
                    'quantity' => 1,
                ]
            ],
            'payment_method_types' => ['card'],
            'mode' => 'subscription',
            'metadata' => $metadata,
        ]);

        //初始化客户订阅状态
        \LogService::outInfoLog('初始化客户订阅状态開始。');
        $sub_key=[TableConstants::KEY_SUBSCRIPTIONS_USER_ID  => $user_id];
        $sub_data=[
            TableConstants::KEY_SUBSCRIPTIONS_SESSION_ID => $checkout["id"],
        ];

        $this->subscriptionRepository->init($sub_key,$sub_data);

        \LogService::outInfoLog('初始化客户订阅状态処理完了。');

        return new SimpleResource(
            [
                "type" => "stripe",
                "url" => $checkout["url"]
            ]
        );
    }

    public function success()
    {
        if (config('app.env') === 'local') {
            return redirect('/#/users/setting');
        }else{
            return redirect()->secure('/#/users/setting');
        }
    }

    public function manageStripeSession(Request $request)
    {
        $subscription = $this->subscriptionRepository->getSubscribedByUserId(Auth::user()->id);
        if(empty($subscription)){
            return new AppErrorResource(
                [
                    AppConstants::RES_JSON_KEY_MSG => 'サブスクリプション存在しないため、処理が失敗しました。'
                ]
            );
        }
        $subscription_id = $subscription->subscription_id;
        $customer = $this->getCustomerByStripeId($subscription_id);
        $session = $this->stripe->billingPortal->sessions->create([
            'customer' => $customer,
            'return_url' => $request->getSchemeAndHttpHost() . '/api/stripe/success',
        ]);

        $portalUrl = $session->url;
        return $portalUrl;
    }

    public function stripeWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sig_header = $request->header('Stripe-Signature');
        $endpoint_secret = config('services.stripe.webhook.secret');

        try {
            $event = Webhook::constructEvent(
                $payload,
                $sig_header,
                $endpoint_secret
            );
        } catch (\UnexpectedValueException $e) {
            // Invalid payload
            \Log::warning("webhook: Invalid payload.");
            return response()->json('Invalid payload.', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            // Invalid signature
            \Log::warning("webhook: Invalid signature.");
            return response()->json('Invalid signature.', 400);
        }

        $type = $event['type'];
        $object = $event['data']['object'];

        switch($type){
            case 'checkout.session.completed':
                if (isset($object['metadata']['plan_id'])&& isset($object['metadata']['plan_name'])) {
                    //用户支付成功后的处理
                    \LogService::outInfoLog('用户支付成功后的处理开始');
                    $session_id = $object['id'];
                    $subscription_id = $object['subscription'];
                    $subscription = $this->stripe->subscriptions->retrieve($subscription_id);
                    $end_time = date('Y-m-d H:i:s', $subscription['current_period_end']);
                    $sub_data = [
                        TableConstants::KEY_SUBSCRIPTIONS_SESSION_ID => $session_id,
                        TableConstants::KEY_SUBSCRIPTIONS_STRIPE_STATUS => AppConstants::STRIPE_STATUS["active"],
                        TableConstants::KEY_SUBSCRIPTIONS_SUBSCRIPTION_ID => $subscription_id,
                        TableConstants::KEY_SUBSCRIPTIONS_ENDS_AT => $end_time,
                        TableConstants::KEY_SUBSCRIPTIONS_PLAN_ID => $object['metadata']['plan_id'],
                        TableConstants::KEY_SUBSCRIPTIONS_NAME => $object['metadata']['plan_name']
                    ];
                    $this->subscriptionRepository->updateBySession($sub_data);
                    \LogService::outInfoLog('用户支付成功后的处理结束');
                }
                break;
            case 'invoice.paid':
                //用户续费成功，更新订阅到期时间
                \LogService::outInfoLog('用户订阅到期时间更新处理开始');
                $subscription_id = $object['subscription'];
                $subscription = $this->stripe->subscriptions->retrieve($subscription_id);
                $end_time = date('Y-m-d H:i:s', $subscription['current_period_end']);
                $sub_data = [
                    TableConstants::KEY_SUBSCRIPTIONS_SUBSCRIPTION_ID => $subscription_id,
                    TableConstants::KEY_SUBSCRIPTIONS_ENDS_AT => $end_time,
                ];
                $this->subscriptionRepository->updateBySubId($sub_data);
                \LogService::outInfoLog('用户订阅到期时间更新处理结束');
            case 'customer.subscription.updated':
                // 用户取消订阅时，或者取消订阅的用户重新续约
                $pre_session = $event['data']['previous_attributes'];
                if (isset($pre_session['cancel_at_period_end'])) {
                    \LogService::outInfoLog('用户订阅状态更新处理开始');
                    $end_time = date('Y-m-d H:i:s', $object['cancel_at']);
                    $this->subscriptionRepository->updateStatus($event, $end_time);
                    \LogService::outInfoLog('用户订阅状态更新处理结束');
                }
                break;
            default:
                \Log::debug("Unhandled stripe event type:".$type);
        }   


        // return response()->json('null', 200);

    }

    public function getCustomerByStripeId($subscription_id){
        $stripe = new StripeClient(config('services.stripe.secret'));
        $subscription = $stripe->subscriptions->retrieve($subscription_id, []);
        $customer = $subscription->customer;
        return $customer;
    }

    public function getNextPaymentAt($subscription_id){
        $stripe = new StripeClient(config('services.stripe.secret'));
        $customer = $this->getCustomerByStripeId($subscription_id);
        $next_payment_attempt  = $stripe->invoices->upcoming([
            'customer' => $customer,
        ], [])->next_payment_attempt;

        return $next_payment_attempt;
    }
}
