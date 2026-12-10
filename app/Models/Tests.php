<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tests extends Model
{
    protected $table = 'tests';
    protected $primaryKey = 't_id';
    protected $fillable = [
        't_id',
        't_type',
        't_u_id',
        't_e_id',
        't_questions',
        't_length',
        't_answered',
        't_time_start',
        't_timer_end',
        'created_at',
        'updated_at',
    ];
}