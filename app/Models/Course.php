<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Course extends Model {
    protected $fillable = ['name', 'code'];
    public function questionBlocks() { return $this->hasMany(QuestionBlock::class); }
}
