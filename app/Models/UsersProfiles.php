<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsersProfiles extends Model
{
    protected $table = 'users_profiles';
    protected $primaryKey = 'up_id';
    protected $fillable = [
        'up_id',
        'up_u_id',
        'up_dob',
        'up_gender',
        'up_address',
        'up_city',
        'up_country',
        'up_image',
        'up_name_safety',
        'updated_at',
    ];
}