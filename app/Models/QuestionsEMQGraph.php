<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionsEMQGraph extends Model
{
    protected $table = 'q_emq_graph_questions';
    protected $primaryKey = 'emqg_id';
    protected $fillable = [
        'emqg_id',
        'emqg_emq_id',
        'emqg_inner_q_id',
        'emqg_ans_1',
        'emqg_ans_2',
        'emqg_ans_3',
        'emqg_ans_4',
        'emqg_ans_5',
        'emqg_ans_6',
        'emqg_ans_7',
        'emqg_ans_8',
        'emqg_ans_9',
        'emqg_ans_10',
        'emqg_ans_11',
        'emqg_ans_12',
        'emqg_ans_13',
        'emqg_ans_14',
        'emqg_ans_15',
        'emqg_ans_16',
        'emqg_ans_17',
        'emqg_ans_18',
        'emqg_ans_19',
        'emqg_ans_20',
        'emqg_ans_21',
        'emqg_ans_22',
        'emqg_ans_23',
        'emqg_ans_24',
        'emqg_ans_25',
        'created_at',
        'updated_at',
    ];
}