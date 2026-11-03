<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 32)->default('operations_staff')->after('password');
            $table->string('phone', 20)->nullable()->after('role');
            $table->string('company_name')->nullable()->after('phone');
            $table->foreignId('hub_id')->nullable()->after('company_name');
            $table->boolean('is_active')->default(true)->after('hub_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'company_name', 'hub_id', 'is_active']);
        });
    }
};
