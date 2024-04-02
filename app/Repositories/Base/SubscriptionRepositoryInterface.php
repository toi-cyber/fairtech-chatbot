<?php

namespace App\Repositories\Base;


interface SubscriptionRepositoryInterface
{
    //初始化一条订阅记录
    public function init($key,$data);
    //更新一条订阅记录，通过session_id
    public function updateBySession($data);
    //更新一条订阅记录，通过subscription_id
    public function updateBySubId($data);
    //更新一条订阅记录的状态
    public function updateStatus($event_obj,$end_time);
    //查询用户是否处于订阅状态
    public function getSubscribedByUserId($user_id);
    //创建一条免费使用订阅记录
    public function createFreeSubscription($user_id);
    public function createFreeSubByLogin($user_id);
    //判断当前用户是否是自动订阅
    public function isAutoSubscribed($user_id);
    //取消用户自动订阅
    public function cancelAutoSubscribed($user_id);
}
