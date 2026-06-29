<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('answer_keys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('card_template_id')->constrained('card_templates');
            $table->foreignId('batch_id')->constrained('batches')->cascadeOnDelete();
            $table->string('tema')->nullable();
            $table->string('area')->nullable();
            $table->json('answers');
            $table->string('key_image_path')->nullable();
            $table->enum('status', ['pendiente', 'procesada', 'error'])->default('pendiente');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('answer_keys'); }
};
