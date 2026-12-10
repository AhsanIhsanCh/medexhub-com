<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsersTypes extends Model
{
   protected $table = 'user_types';
    protected $primaryKey = 'ut_id';
    protected $fillable = [
        'ut_id',
        'ut_name',
        'ut_color',
        'created_at',
        'updated_at',
    ];
}