<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChatHistory extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'chat_history';
    protected $fillable = [
        'chat_id', 'user_id', 'lawyer_id', 'question', 'answer', 'is_favorite'
    ];

    public static function storeChatRecord($data)
    {
        return self::create($data);
    }
}
