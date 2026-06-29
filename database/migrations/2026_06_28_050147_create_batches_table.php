<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('card_template_id')->constrained('card_templates');
            $table->foreignId('uploaded_by')->constrained('users');
            $table->enum('status', ['en_cola', 'procesando', 'completado', 'fallido'])->default('en_cola');
            $table->integer('total_cards')->default(0);
            $table->integer('processed_cards')->default(0);
            $table->string('file_path')->nullable();
            $table->bigInteger('file_size')->default(0);
            $table->string('error_message')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('batches'); }
};
