<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Tags;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'category_id', 'title', 'description', 'body', 'updated_at'])]
class Blog extends Model
{
    use SoftDeletes;

    protected $table = 'blogs';

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed()->withDefault([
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