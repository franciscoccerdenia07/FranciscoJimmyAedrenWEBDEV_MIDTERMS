<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Tags;
use App\Models\Category;
class Blog extends Model{
    protected $table ="blogs";
    public function user(){
        return $this->belongsTo(User::class)->withDefault([
            'first_name'=>'Unknown',
            'last_name'=>'Author'
        ]);
    }

    public function tags(){
            return $this->belongsToMany(Tags::class, 'blog_tag');
        }
    public function category(){
            return $this->belongsTo(Category::class);
        }
}

