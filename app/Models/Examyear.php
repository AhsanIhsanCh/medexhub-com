<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Examyear extends Model
{
    protected $table = 'exam_years';
    protected $primaryKey = 'ey_id';
    protected $fillable = [
        'ey_id',
        'ey_name',
        'ey_status',
        'created_at',
        'updated_at',
    ];
}