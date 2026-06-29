<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BatchResult extends Model {
    protected $fillable = ['batch_id', 'student_code', 'student_name', 'answers', 'scores', 'total_score', 'image_path', 'status', 'error_detail'];
    protected $casts = ['answers' => 'array', 'scores' => 'array'];

    public function batch() { return $this->belongsTo(Batch::class); }
}
