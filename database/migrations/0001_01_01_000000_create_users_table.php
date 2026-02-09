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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name',100);
            $table->string('email',50)->unique();
            $table->datetime('email_verified_at')->nullable();
            $table->integer('company_id')->nullable()->unsigned();
            $table->integer('netsuite_internal_id')->nullable();
            $table->string('subsidiary',20)->nullable();
            $table->string('password');
            $table->string('account_type', 45)->nullable();
            $table->string('account_role', 45)->nullable();
            $table->text('group_role')->nullable();
            $table->datetime('last_login')->nullable();
            $table->string('fcm_token', 255)->nullable();
            $table->string('api_token', 255)->nullable();
            $table->string('api_refresh_token', 255)->nullable();
            $table->bigInteger('status')->nullable();
            $table->tinyInteger('status_integrasi')->nullable();
            $table->string('key', 255)->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id', 'company_idx');
            $table->index('account_type', 'account_type_idx');
            $table->index('status', 'status_idx');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
