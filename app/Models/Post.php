<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
      'user_id',
      'title',
      'description',
      'available_from',
      'available_to',
      'opening_days',
      'is_active',
    ];

    protected $casts = [
        'available_from' => 'datetime:H:i',
        'available_to' => 'datetime:H:i',
        'opening_days' => 'array',
        'is_active' => 'boolean',
    ];

    //quien creo el post
    public function user(){
        return $this->belongsTo(User::class);
    }

     // post al que pertenece el comentario
    public function comments(){
        return $this->hasMany(PostComment::class)->latest();
    }

    public function photos(){
        return $this->hasMany(PostPhoto::class)->orderBy('order');
    }

    public function ratings(){
        return $this->hasMany(PostRating::class);
    }
}
