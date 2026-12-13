<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Blog;
class Tags extends Model
{
    protected $table="tags";
    public function blogs(){
            return $this->belongsToMany(Blog::class, 'blog_tag');
        }
}
