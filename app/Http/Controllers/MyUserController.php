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

    public function add() {
        $statuses = DB::table('statuses')->get();
        return view('myusers.addedit', compact('statuses'));
    }

    public function submit(Request $request) {

        $request->validate([
            'first_name' => ['required'],
            'last_name' => ['required', 'min:2'],
            'email' => ['required', 'email', Rule::unique('users','email')] ], 
            ['email.unique' => 'This Email is already taken.']);


        DB::table('users')-> insert([
            'first_name' =>$request->input('first_name'),
            'last_name' =>$request->input('last_name'),
            'email'=>$request->input('email'),
            'status_id'=>$request->input('status'),
            'created_at'=>date('Y-m-d H:i:s')
        ]);

        return redirect()->route('myusers.index');
    }

    public function edit(User $user) {
        $statuses = DB::table('statuses')->get();
        return view('myusers.addedit', compact('statuses','user'));
    }

    public function update(Request $request, User $user) {

       $request->validate([
            'first_name' => ['required'],
            'last_name' => ['required', 'min:2'],
            'email' => ['required', 'email', Rule::unique('users','email')->ignore($user->id)] ], 
            ['email.unique' => 'This Email is already taken.']);


            $user-> update([
                'first_name' =>$request->input('first_name'),
                'last_name' =>$request->input('last_name'),
                'email'=>$request->input('email'),
                'status_id'=>$request->input('status'),
                'updated_at'=>date('Y-m-d H:i:s')
            ]);

        return redirect()->route('myusers.index');
    }
}

