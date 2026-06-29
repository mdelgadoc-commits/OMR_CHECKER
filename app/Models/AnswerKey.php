<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AnswerKey extends Model {
    protected $fillable = ['card_template_id','batch_id','tema','area','answers','key_image_path','status'];
    protected $casts = ['answers' => 'array'];

    public function batch() { return $this->belongsTo(Batch::class); }
    public function cardTemplate() { return $this->belongsTo(CardTemplate::class); }
}
