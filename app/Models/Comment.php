<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'blog_id', 'comment_details', 'created_at'])]
class Comment extends Model
{
    protected $table="comments";
    public function blog(){
        return $this->belongsTo(Blog::class, 'blog_id');
    }

    public function user(){
    return $this->belongsTo(User::class, 'user_id');
    }
}
