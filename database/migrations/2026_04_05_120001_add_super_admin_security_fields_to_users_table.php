<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('must_change_password');
            $table->timestamp('suspended_at')->nullable()->after('is_active');
            $table->timestamp('last_login_at')->nullable()->after('suspended_at');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            $table->boolean('two_factor_required')->default(false)->after('last_login_ip');
            $table->unsignedInteger('session_version')->default(1)->after('two_factor_required');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_active',
                'suspended_at',
                'last_login_at',
                'last_login_ip',
                'two_factor_required',
                'session_version',
            ]);
        });
    }
};
