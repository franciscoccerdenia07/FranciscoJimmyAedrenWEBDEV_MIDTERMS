<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PagesController extends Controller
{
    public function create(){
        Log::info('======CREATE PAGE======');
        return view('user.create');
    }

    public function admin(){
        Log::info('======ADMIN PAGE======');
        return view('admin');
    }

    public function form(){
        Log::info('======FORM PAGE======');
        return view('form');
}
    public function sample(){
        Log::info('======SAMPLE PAGE======');
        return view('user.sample');

    }

    public function user($id){
        Log::info('======USER/ID PAGE======');
        return "<a href='".route('userEdit', $id)."'>Cerdenia User Page</a>";
    
        }
    

}
