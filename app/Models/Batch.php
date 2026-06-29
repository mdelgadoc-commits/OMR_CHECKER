<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Batch extends Model {
    protected $fillable = ['name', 'card_template_id', 'uploaded_by', 'status', 'total_cards', 'processed_cards', 'file_path', 'file_size', 'error_message'];

    const MAX_FILE_SIZE = 25 * 1024 * 1024; // 5 cartillas Addison ~25MB

    public function cardTemplate() { return $this->belongsTo(CardTemplate::class); }
    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
    public function answerKeys() { return $this->hasMany(\App\Models\AnswerKey::class); }
    public function results() { return $this->hasMany(BatchResult::class); }
}
// add
// add

// Relación answer keys - agregada
