<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupTask extends Model
{
    protected $fillable = [
        'conversation_id',
        'description',
        'type',
        'required_amount',
        'points',
        'created_by',
    ];

    // conversacion grupal está asociada
    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    // quien creo la tarea
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // usuarios que tienen esta tarea y su progreso
    public function users()
    {
        return $this->belongsToMany(User::class, 'group_task_user')
                    ->withPivot(['progress', 'completed_at', 'verified_at', 'claimed_at'])
                    ->withTimestamps();
    }

}
