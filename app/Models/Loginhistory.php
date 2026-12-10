<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loginhistory extends Model
{
    protected $table = 'login_history';
    protected $primaryKey = 'lh_id';
    protected $fillable = [
        'lh_id',
        'lh_u_id',
        'lh_ip',
        'lh_status',
        'lh_login_time',
        'lh_logout_time',
    ];
}