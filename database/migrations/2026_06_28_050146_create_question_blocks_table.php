<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('question_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('card_template_id')->constrained('card_templates')->cascadeOnDelete();
            $table->foreignId('course_id')->constrained('courses');
            $table->integer('question_start');
            $table->integer('question_end');
            $table->integer('total_questions');
            $table->json('coordinates');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('question_blocks'); }
};
