<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'post';

    protected $fillable = ['title', 'content', 'image', 'author', 'category', 'tags', 'status', 'published_at', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}


?>