<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointment_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('cin');
            $table->string('email');
            $table->string('phone', 20);
            $table->foreignId('specialite_id')->constrained('specialites')->cascadeOnDelete();
            $table->date('preferred_date');
            $table->enum('status', ['pending', 'accepted', 'declined'])->default('pending')->index();
            $table->foreignId('rdv_id')->nullable()->constrained('rdvs')->nullOnDelete();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('handled_at')->nullable();
            $table->string('decline_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_requests');
    }
};
