<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionsMCQ extends Model
{
    protected $table = 'q_mcq_questions';
    protected $primaryKey = 'mcq_id';
    protected $fillable = [
        'mcq_id',
        'mcq_e_id',
        'mcq_e_inner_level',
        'mcq_question',
        'mcq_op_1',
        'mcq_op_2',
        'mcq_op_3',
        'mcq_op_4',
        'mcq_op_5',
        'mcq_op_6',
        'mcq_op_7',
        'mcq_op_8',
        'mcq_op_count',
        'mcq_a',
        'mcq_d',
        'mcq_link',
        'mcq_ey_id',
        'mcq_medicine',
        'mcq_status',
        'mcq_g_1',
        'mcq_g_2',
        'mcq_g_3',
        'mcq_g_4',
        'mcq_g_5',
        'mcq_g_6',
        'mcq_g_7',
        'mcq_g_8',
        'created_at',
        'updated_at',
    ];
}








