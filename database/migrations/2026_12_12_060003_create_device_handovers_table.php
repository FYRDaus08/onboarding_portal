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
        Schema::create('device_handovers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users');
            $table->foreignId('issued_by')->constrained('users');
            $table->foreignId('device_id')->constrained('devices');
            $table->date('handover_date');
            $table->string('condition');                 // e.g. New, Good, Fair
            $table->text('notes')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->date('return_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('device_handovers');
    }
};
