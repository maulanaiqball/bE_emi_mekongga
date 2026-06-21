<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attempt extends Model
{
    protected $fillable = ['student_id', 'lesson_id', 'score', 'audio_record', 'feedback'];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    public function details()
    {
        return $this->hasMany(AttemptDetail::class);
    }
}
