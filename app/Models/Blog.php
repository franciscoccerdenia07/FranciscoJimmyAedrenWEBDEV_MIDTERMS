<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Tags;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'category_id', 'title', 'description', 'body', 'updated_at'])]
class Blog extends Model
{

    protected $table = 'blogs';
    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'first_name' => 'Unknown',
            'last_name' => 'Author',
        ]);
    }

    public function tags()
    {
        return $this->belongsToMany(Tags::class, 'blog_tag', 'blog_id', 'tag_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comment()
    {
        return $this->hasMany(Comment::class)->latest();
    }
}

/*
1. niremove ko na ung imports and use ng SoftDeletes pati ung withTrashed since exclusive sya sa ganon 
2. nilipat ko na din ung UsersController at BlogsController sa User/BlogController, refer nalang
3. sa destroy methods, imbis na delete() agad, chinange ko na sa pinagusapan nating soft deletion way, 
which is to set that blog/user using it's passed id parameter ung deleted_at to now which is current time/date na pinindot ung delete


*/