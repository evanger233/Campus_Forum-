<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PostImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    // 获取完整URL
    public function getUrlAttribute()
    {
        return asset('storage/' . $this->file_path);
    }
}