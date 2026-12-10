<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionsFC extends Model
{
    protected $table = 'q_fc_questions';
    protected $primaryKey = 'fc_id';
    protected $fillable = [
        'fc_id',
        'fc_e_id',
        'fc_e_inner_level',
        'fc_question',
        'fc_answer',
        'fc_description',
        'fc_link',
        'fc_ey_id',
        'fc_medicine',
        'fc_status',
        'created_at',
        'updated_at',
    ];
}











