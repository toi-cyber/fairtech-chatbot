<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;
use Illuminate\Support\Facades\Hash;

class DefaultLawyerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currentTimestamp = now();
        DB::transaction(function () use ($currentTimestamp) {
            //追加user
            $id1 = DB::table('users')->insertGetId([
                'email' => 'seigi@legalai.co.jp',
                'password' => Hash::make('Legalai@123'),
                'gender' => 'M',
                'lastname' => '理上',
                'firstname' => '正義',
                'created_at' => $currentTimestamp,
                'updated_at' => $currentTimestamp,
            ]);

            $id2 = DB::table('users')->insertGetId([
                'email' => 'aiko@legalai.co.jp',
                'password' => Hash::make('Legalai@123'),
                'gender' => 'F',
                'lastname' => '理上',
                'firstname' => '愛子',
                'created_at' => $currentTimestamp,
                'updated_at' => $currentTimestamp,
            ]);
            DB::table('model_has_roles')->insert([
                [
                    'role_id' => 4,
                    // 'role_id' => 10,
                    'model_type' => 'App\\Models\\User',
                    'model_id' => $id1,
                ],
                [
                     'role_id' => 2,
                    // 'role_id' => 8,
                    'model_type' => 'App\\Models\\User',
                    'model_id' => $id2,
                ],
            ]);
            //追加公司
            DB::table('companies')->insert([
                [
                    'company_id' => 'C-001',
                    'company_name' => 'リーガルAI事務所',
                    'uniq_code' => 'legal_ai',
                    'created_at' => $currentTimestamp,
                    'updated_at' => $currentTimestamp,
                ],
            ]);
            //追加律师
            DB::table('lawyers')->insert([
                [
                    'lawyer_id' => 'l-b8a70383-1c38',
                    'lawyer_name' => '理上 正義',
                    'lawyer_gender' => 'M',
                    'lawyer_job' => '弁護士',
                    'lawyer_number' => '1',
                    'user_id' => $id1,
                    'lawyer_ai_avatar_animations' => 'lawyer-ai-avatar/89jlxPRZuJWpf81GWVLAWiYwesfnbp6B3P4VdhHB.mp4',
                    'lawyer_ai_avatar' => 'lawyer-avatar/gE8oJbT8pK9OaDMjSdFUF4sJz1ovjbEFmfhWiO4J.png',
                    'lawyer_is_ai_avatar' => 1,
                    'lawyer_avatar'=>"",
                    'lawyer_intro' => "",
                    'company_id' => 'C-001',
                    'creator_id' => $id1,
                    'updater_id' => $id1,
                    'created_at' => $currentTimestamp,
                    'updated_at' => $currentTimestamp,
                ],
                [
                    'lawyer_id' => 'l-cca3fb73-a0c8',
                    'lawyer_name' => '理上 愛子',
                    'lawyer_gender' => 'F',
                    'lawyer_job' => '弁護士',
                    'lawyer_number' => '2',
                    'user_id' => $id2,
                    'lawyer_ai_avatar_animations' => 'lawyer-ai-avatar/YZwzP3p0k4wBSEZGs9TWnkzm7HPPn2LoyRyuuTDo.mp4',
                    'lawyer_ai_avatar' => 'lawyer-avatar/2XR25ERVCPMp1CLSamIBPcgk3kSLg2TgBr4o4VBo.png',
                    'lawyer_is_ai_avatar' => 1,
                    'lawyer_avatar' => "",
                    'lawyer_intro' => "",
                    'company_id' => 'C-001',
                    'creator_id' => $id1,
                    'updater_id' => $id1,
                    'created_at' => $currentTimestamp,
                    'updated_at' => $currentTimestamp,
                ],
            ]);
        });
    }
}
