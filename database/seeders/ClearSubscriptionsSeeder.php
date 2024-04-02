<?php

namespace Database\Seeders;

use App\Models\User; 
use Illuminate\Support\Facades\DB; 
use Illuminate\Database\Seeder;
use App\Repositories\Base\SubscriptionRepositoryInterface;

class ClearSubscriptionsSeeder extends Seeder
{

    protected $subscriptionRepository;
    protected $lawyerRepository;

    public function __construct(
        SubscriptionRepositoryInterface $subscriptionRepository,
    ) {
        $this->subscriptionRepository = $subscriptionRepository;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 清空 subscriptions 表
        DB::table('subscriptions')->truncate();

        // 遍历 users 表
        User::all()->each(function ($user) {
            $this->subscriptionRepository->createFreeSubByLogin($user->id);
        });
    }
}
