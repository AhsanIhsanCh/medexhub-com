<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestsReviewed extends Model
{
    protected $table = 'tests_reviews';
    protected $primaryKey = 'tr_id';
    protected $fillable = [
        'tr_id',
        'tr_u_id',
        'tr_e_id',
        'tr_questions',
        'created_at',
        'updated_at',
    ];
}