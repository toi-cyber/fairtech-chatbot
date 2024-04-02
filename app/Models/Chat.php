<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Chat extends Model
{
    use HasFactory;
    use SoftDeletes;
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */

    protected $guarded = [];

    protected $hidden = [
        'created_at',
        // 'updated_at',
    ];

    // 一个聊天记录对应一个律师
    public function lawyer()
    {
        return $this->belongsTo(Lawyer::class, 'lawyer_id', 'lawyer_id');
    }

    // 一个聊天记录对应一个用户
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
