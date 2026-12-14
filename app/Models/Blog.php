<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;

    protected $table = 'blogs';

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'body',
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed()->withDefault([
            'first_name' => 'Unknown',
            'last_name' => 'Author',
        ]);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tags::class, 'blog_tag', 'blog_id', 'tag_id');
    }
}