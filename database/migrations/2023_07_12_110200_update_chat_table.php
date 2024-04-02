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
        Schema::table('chat', function ($table) {
            $table->dropColumn('date');
            $table->string('chat_id',20)->after("id");
            $table->boolean('is_favorite')->default(false)->after("answer");
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::rename('chat', 'chats');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('chats', 'chat');
    }
};
