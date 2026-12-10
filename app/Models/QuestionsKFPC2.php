<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionsKFPC2 extends Model
{
    protected $table = 'q_kfpc2_questions';
    protected $primaryKey = 'kfpc2_id';
    protected $fillable = [
        'kfpc2_id',
        'kfpc2_cat_id',
        'kfpc2_cat_level',
        'kfpc2_question',
        'kfpc2_q_1',
        'kfpc2_a_1',
        'kfpc2_op_1',
        'kfpc2_tab_1',
        'kfpc2_tab_row_1',
        'kfpc2_tab_col_1',
        'kfpc2_q_2',
        'kfpc2_a_2',
        'kfpc2_op_2',
        'kfpc2_tab_2',
        'kfpc2_tab_row_2',
        'kfpc2_tab_col_2',
        'kfpc2_q_3',
        'kfpc2_a_3',
        'kfpc2_op_3',
        'kfpc2_tab_3',
        'kfpc2_tab_row_3',
        'kfpc2_tab_col_3',
        'kfpc2_q_4',
        'kfpc2_a_4',
        'kfpc2_op_4',
        'kfpc2_tab_4',
        'kfpc2_tab_row_4',
        'kfpc2_tab_col_4',
        'kfpc2_q_5',
        'kfpc2_a_5',
        'kfpc2_op_5',
        'kfpc2_tab_5',
        'kfpc2_tab_row_5',
        'kfpc2_tab_col_5',
        'kfpc2_q_6',
        'kfpc2_a_6',
        'kfpc2_op_6',
        'kfpc2_tab_6',
        'kfpc2_tab_row_6',
        'kfpc2_tab_col_6',
        'kfpc2_q_count',
        'kfpc2`_link_1',
        'kfPC2_link_2',
        'kfpc2_link_3',
        'kfpc2_link_active',
        'kfpc2_exam',
        'kfpc2_medicine',
        'kfpc2_hits',
        'kfpc2_status',
        'created_at',
        'updated_at',
    ];
}