<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserEvtntLog extends Model
{
    protected $table = 'user_event_log';
    protected $fillable = [
        'user_id',
        'custom_name',
        'event_type',
        'message_content',
        'created_at',
    ];
    public function user()
    {
        return $this->belongsTo(\App\Models\Users::class, 'user_id');
    }
}
