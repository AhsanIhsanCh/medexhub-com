<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConversationSupport extends Model
{
    protected $table = 'conversation_supports';
    protected $primaryKey = 'cos_id';
    protected $fillable = [
        'cos_id',
        'cos_name',
        'cos_email',
        'cos_category',
        'cos_reference',
        'cos_subject',
        'cos_message',
        'created_at',
        'updated_at',
    ];
}

