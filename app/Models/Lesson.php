<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = ['word', 'meaning', 'text_reference', 'audio_reference', 'difficulty', 'created_by'];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
