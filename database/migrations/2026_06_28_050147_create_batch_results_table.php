<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('batch_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('batches')->cascadeOnDelete();
            $table->string('student_code')->nullable();
            $table->string('student_name')->nullable();
            $table->json('answers');
            $table->json('scores')->nullable();
            $table->float('total_score')->default(0);
            $table->string('image_path')->nullable();
            $table->enum('status', ['ok', 'error', 'modelo_invalido'])->default('ok');
            $table->string('error_detail')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('batch_results'); }
};
