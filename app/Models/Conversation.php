<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = [
        'chat_id',
        'model',
        'question',
        'answer',
    ];

    // relationship
    public function chat(){
        return $this->belongsTo(Chat::class, 'chat_id');
    }
}
