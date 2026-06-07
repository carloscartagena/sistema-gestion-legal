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
        Schema::create('hearings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('legal_cases')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('hearing_date');
            $table->string('hearing_time', 10);
            $table->string('location');
            $table->string('court_room', 100)->nullable();
            $table->enum('status', [
                'scheduled', 'completed', 'postponed', 'cancelled'
            ])->default('scheduled');
            $table->text('result')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('hearing_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hearings');
    }
};
