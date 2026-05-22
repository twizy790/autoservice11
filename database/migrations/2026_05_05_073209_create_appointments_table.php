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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('service_id')->constrained()->onDelete('restrict');
            $table->date('appointment_date');
            $table->time('appointment_time');
            $table->enum('status', ['new', 'confirmed', 'completed', 'cancelled'])->default('new');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Индекс для проверки занятости слота
            $table->index(['service_id', 'appointment_date', 'appointment_time']);
        });
    }

    public function user() { return $this->belongsTo(User::class); }
    public function service() { return $this->belongsTo(Service::class); }  
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
