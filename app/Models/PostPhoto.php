<?php

namespace App\Models;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;

class PostPhoto extends Model
{
    protected $fillable = [
        'post_id',
        'file_path',
        'original_name',
        'order',
    ];

    protected $appends = ['url'];

      public function getUrlAttribute(): string
    {
        return Storage::url($this->file_path);
    }

    public function getFilePath(): string{
        return asset('storage/' . $this->file_path);
    }

    public function post(){
        return $this->belongsTo(Post::class);
    }
}
