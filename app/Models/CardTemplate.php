<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CardTemplate extends Model {
    protected $fillable = ['name', 'model', 'total_questions', 'graded_questions', 'bubble_coordinates', 'metadata', 'created_by'];
    protected $casts = ['bubble_coordinates' => 'array', 'metadata' => 'array'];

    public function questionBlocks() { return $this->hasMany(QuestionBlock::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function validateBlockSum(): bool {
        $sum = $this->questionBlocks()->sum('total_questions');
        return $sum === $this->graded_questions;
    }
}
