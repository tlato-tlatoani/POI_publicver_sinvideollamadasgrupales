<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPoints extends Model
{
    protected $fillable = [
        'user_id',
        'conversation_id',
        'group_task_id',
        'points',
        'reason',
    ];

    protected $casts = [
        'points' => 'integer',
    ];

    // usuario al que pertenecen los puntos
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // conversación relacionada si aplica
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    // tarea grupal relacionada si aplica
    public function groupTask()
    {
        return $this->belongsTo(GroupTask::class);
    }
}