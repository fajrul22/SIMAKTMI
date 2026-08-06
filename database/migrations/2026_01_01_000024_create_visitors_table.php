<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('id_number')->nullable(); // KTP/Passport
            $table->string('phone')->nullable();
            $table->string('company')->nullable();
            $table->string('purpose')->nullable();
            $table->string('host_name')->nullable(); // employee they're visiting
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('vehicle_plate')->nullable();
            $table->string('photo')->nullable();
            $table->timestamp('check_in')->nullable();
            $table->timestamp('check_out')->nullable();
            $table->string('badge_number')->nullable();
            $table->string('qr_token')->nullable();
            $table->string('status')->default('checked_in');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
