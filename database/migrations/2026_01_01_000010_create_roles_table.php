<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // admin, hr, security_supervisor, control_room, it_admin, scanner_foodcourt, scanner_gate, scanner_transport, scanner_visitor, employee
            $table->string('display_name');
            $table->string('guard')->default('web'); // web, scanner, employee
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
