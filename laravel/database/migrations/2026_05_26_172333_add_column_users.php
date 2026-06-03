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
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['email', 'email_verified_at', 'password', 'remember_token', 'name']);
            $table->addColumn('string', 'chat_id')->nullable();
            $table->addColumn('string', 'login')->nullable();
            $table->addColumn('boolean', 'pd_agree')->default(false);
            $table->addColumn('boolean', 'send_news_agree')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['chat_id', 'login', 'pd_agree', 'send_news_agree']);
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('name');
            $table->rememberToken();
        });
    }
};
