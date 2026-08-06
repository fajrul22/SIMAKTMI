<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->nullable()->constrained()->nullOnDelete();
            $table->string('qr_token', 64)->nullable(); // store the scanned token
            $table->string('scan_type'); // foodcourt, gate_in, gate_out, transport, visitor, emergency
            $table->string('scan_location')->nullable(); // gate name, foodcourt name, etc.
            $table->foreignId('gate_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('foodcourt_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('transport_id')->nullable()->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['success', 'rejected'])->default('success');
            $table->string('reject_reason')->nullable(); // akses_ditolak, sudah_makan, di_luar_jam_makan, roster_tidak_ditemukan, status_off
            $table->string('scanned_by')->nullable(); // user or device name
            $table->timestamp('scanned_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scan_logs');
    }
};
