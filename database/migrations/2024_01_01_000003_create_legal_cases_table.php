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
        Schema::create('legal_cases', function (Blueprint $table) {
            $table->id();
            $table->string('case_number')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('case_type', [
                'civil', 'penal', 'laboral', 'familiar',
                'comercial', 'administrativo', 'constitucional'
            ]);
            $table->enum('status', [
                'open', 'in_progress', 'pending', 'closed', 'archived'
            ])->default('open');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->foreignId('client_id')->constrained('clients')->onDelete('restrict');
            $table->foreignId('lawyer_id')->constrained('users')->onDelete('restrict');
            $table->string('court')->nullable();
            $table->string('judge')->nullable();
            $table->date('filing_date')->nullable();
            $table->date('closing_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('case_type');
            $table->index('status');
            $table->index('priority');
            $table->index('filing_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_cases');
    }
};
