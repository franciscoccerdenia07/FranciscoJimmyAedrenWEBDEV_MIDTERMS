<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Blog;
use App\Models\User;

class BlogController extends Controller{
    public function index(){
        Log::info('======BLOG LIST PAGE======');
        $blogs = Blog::get();
        return view('blogs.index', compact('blogs'));
    }

    public function create(){
        Log::info('======BLOG CREATE PAGE======');
        $users = User::get();
        return view('blogs.create', compact('users'));
    }
    public function store(Request $request){
        Log::info("Created a blog");
        DB::table('blogs')->insert([
            'user_id'=> $request->input('user_id'),
            'title'=> $request->input('title'),
            'description'=> $request->input('description'),
            'body'=> $request->input('body'),
            'created_at'=>date('Y-m-d H:i:s'),
            'updated_at'=>date('Y-m-d H:i:s')
        ]);

        Log::info('=====END=====');
        return redirect()->route('blogs.index');
    }
}