<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            // 修改字段名
            $table->renameColumn('stripe_id', 'subscription_id');

            // 追加新字段
            $table->string('session_id')->nullable()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            // 撤销字段名修改
            $table->renameColumn('subscription_id', 'stripe_id');

            // 删除新增字段
            $table->dropColumn('session_id');
        });
    }
};
