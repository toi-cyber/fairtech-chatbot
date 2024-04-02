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
            $table->renameColumn('stripe_price', 'plan_id');
        });
        
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->bigInteger('plan_id')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('plan_id')->change();
        });

        Schema::table('subscriptions', function (Blueprint $table) {
            $table->renameColumn('plan_id', 'stripe_price');
        });
    }
};
