<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Validation\Rule;

class MyUserController extends Controller{
    public function index(){
        Log::info('======USERS PAGE======');
        $users=User::get();
        return view('myusers.index', compact('users'));
    }

    public function store(Request $request){
        DB::table('users')-> insert([
            'first_name' =>$request->input('first_name'),
            'last_name' =>$request->input('last_name'),
            'email'=>$request->input('email'),
            'created_at'=>date('Y-m-d H:i:s'),
        ]);

        Log::info('User saved.');
        return redirect()->route('myusers.index');
    }

    
}

