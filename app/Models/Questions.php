<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Questions extends Model
{
    protected $table = 'questions';
    protected $primaryKey = 'q_id';
    protected $fillable = [
        'q_id',
        'q_e_id',
        'q_e_inner_level',
        'q_qt_id',
        'q_question_id',
        'q_difficulty',
        'q_status',
        'q_admin',
        'q_home_show',
        'created_at',
        'updated_at',
    ];
}
