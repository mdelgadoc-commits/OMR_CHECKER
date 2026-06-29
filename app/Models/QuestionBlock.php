<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class QuestionBlock extends Model {
    protected $fillable = ['card_template_id', 'course_id', 'question_start', 'question_end', 'total_questions', 'coordinates'];
    protected $casts = ['coordinates' => 'array'];

    public function cardTemplate() { return $this->belongsTo(CardTemplate::class); }
    public function course() { return $this->belongsTo(Course::class); }
}
