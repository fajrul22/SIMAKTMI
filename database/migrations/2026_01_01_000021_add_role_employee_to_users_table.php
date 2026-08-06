<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add role_id and employee_id to existing users table
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->foreignId('employee_id')->nullable()->after('role_id')->constrained()->nullOnDelete();
            $table->string('guard')->default('admin')->after('employee_id'); // admin, scanner, employee
            $table->boolean('is_active')->default(true)->after('guard');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
            $table->dropConstrainedForeignId('employee_id');
            $table->dropColumn(['guard', 'is_active']);
        });
    }
};
