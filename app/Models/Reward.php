<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
        protected $fillable = [
            'user_id',
            'reward_id',
            'points_spent',
            'redeemed_at',
        ];

        protected $casts = [
            'redeemed_at' => 'datetime',
            'points_spent' => 'integer',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function reward()
        {
            return $this->belongsTo(Reward::class);
        }
    }   

