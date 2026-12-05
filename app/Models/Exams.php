<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exams extends Model
{
    protected $table = 'exams';
    protected $primaryKey = 'e_id';
    protected $fillable = [
        'e_id',
        'e_name',
        'e_bolt',
        'e_count',
        'e_info',
        'e_color',
        'e_short_description',
        'e_description',
        'e_inner_level',
        'e_level',
        'e_qt_id',
        'e_price1m',
        'e_price3m',
        'e_price6m',
        'e_price1y',
        'e_link',
        'e_status',
        'created_at',
        'updated_at',
    ];
}