<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionsType extends Model
{
    protected $table = 'q_type_questions';
    protected $primaryKey = 'qt_id';
    protected $fillable = [
        'qt_id',
        'qt_name',
        'qt_page',
        'qt_status',
        'qt_show_status',
        'qt_detail',
        'created_at',
        'updated_at',
        
    ];
}