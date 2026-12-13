<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Blog;
class Category extends Model
{
    protected $table="categories";
     public function blogs(){
            return $this->hasMany(Blog::class);
        }
}
