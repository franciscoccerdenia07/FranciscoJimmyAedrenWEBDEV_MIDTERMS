<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Blog extends Model{
    protected $table ="blogs";
    public function user(){
        return $this->belongsTo(User::class)->withDefault([
            'first_name'=>'Unknown',
            'last_name'=>'Author'
        ]);
    }
}

