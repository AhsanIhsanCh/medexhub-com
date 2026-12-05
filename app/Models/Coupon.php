<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $table = 'coupons';
    protected $primaryKey = 'coup_id';
    protected $fillable = [
        'coup_id',
        'coup_e_id',
        'coup_coupon',
        'coup_discount_type',
        'coup_discount',
        'coup_exp_date',
        'coup_usage',
        'coup_status',
        'coup_remarks',
        'created_at',
        'updated_at',
    ];
}
