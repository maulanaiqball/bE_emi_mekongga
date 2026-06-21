<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttemptDetail extends Model
{
    protected $fillable = ['attempt_id', 'phoneme', 'score'];
}
