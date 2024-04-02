<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlansTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('plans')->truncate();

        DB::table('plans')->insert([
            [
                'name' => '無料(個人/法人)',
                'price'=>0,
                'type' => 'free',
                'stripe_price_id' => null,
                'period' => 30,
                'period_detail' =>'無料で相談！お試しプラン。<br>誰でも登録可能。（一部の機能使用に制限がかかる場合があります）',
                'detail' => '無料で相談！お試しプラン。<br>誰でも登録可能。（一部の機能使用に制限がかかる場合があります）',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'スタンダード(一般ユーザ)',
                'price' => 300,
                'type' => 'basic',
                'stripe_price_id' => '',
                'period' => 'monthly',
                'period_detail' =>'<span style="font-weight: bold;"> 1ヶ月</span><br>毎月課金されます。サブスクリプションはキャンセルするまで継続されます。',
                'detail' => '気軽に相談！スタンダードプラン。<br>1人のみ登録可能。（個人のみ）',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'プロフェッショナル(弁護士/事務所ユーザ)',
                'price' => 990,
                'type' => 'business',
                'stripe_price_id' => '',
                'period' => 'monthly',
                'period_detail' =>'<span style="font-weight: bold;"> 1ヶ月</span><br>毎月課金されます。サブスクリプションはキャンセルするまで継続されます。',
                'detail' => '充実した機能で相談！プロフェッショナルプラン。',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'プロフェッショナル(弁護士/事務所ユーザ)',
                'price' => 9900,
                'type' => 'business',
                'stripe_price_id' => '',
                'period' => 'yearly',
                'period_detail' =>' <span style="font-weight: bold;">12ヶ月（1年一括払い）</span><br>12ヶ月ごとに課金されます。サブスクリプションはキャンセルするまで継続されます。',
                'detail' => '充実した機能で相談！プロフェッショナルプラン。<br>12ヶ月契約の年一括払いなら9,900円とお得です！（実質2ヶ月無料）',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
