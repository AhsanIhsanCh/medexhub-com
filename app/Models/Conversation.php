<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $table = 'conversations';
    protected $primaryKey = 'co_id';
    protected $fillable = [
        'co_id',
        'co_u_id',
        'co_qt_id',
        'co_q_id',
        'co_inner_q',
        'co_message_type',
        'co_message',
        'co_status',
        'created_at',
        'updated_at',
    ];
}