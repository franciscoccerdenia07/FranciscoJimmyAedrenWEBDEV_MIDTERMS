<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Models\Status;
use Illuminate\Validation\Rule;
use App\Http\Requests\UpdateUserRequest;

class UserController extends Controller
{
     public function index(Request $request){
        $query = User::with('status')->withCount('blogs')->whereNull('deleted_at');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        $users = $query->paginate(10)->withQueryString();
        $statuses = Status::all();
        $selectedStatus = $statuses->firstWhere('id', $request->status_id);
        return view('users.index', compact('users', 'statuses', 'selectedStatus'));
    }


      public function destroy($id){
        $user = User::whereNull('deleted_at')->find($id);
        $user->deleted_at = now();
         $user->save();
        return redirect()->route('users.index')->with('success', 'User moved to trash');
    }


   public function back(){
      return redirect()->route('create');
   }

   public function add() {
      $statuses = DB::table('statuses')->get();
      return view('myusers.addedit', compact('statuses'));
  }

  public function submit(AddUserRequest $request) {

      DB::table('users')-> insert([
          'first_name' =>$request->input('first_name'),
          'last_name' =>$request->input('last_name'),
          'email'=>$request->input('email'),
          'status_id'=>$request->input('status'),
          'created_at'=>date('Y-m-d H:i:s')
      ]);

      return redirect()->route('users.index')->with('success', 'User Successfully Added.');
  }

  public function edit(User $user) {
      $statuses = DB::table('statuses')->get();
      return view('myusers.addedit', compact('statuses','user'));
  }

  public function update(UpdateUserRequest $request, User $user) {

          $user-> update([
              'first_name' =>$request->input('first_name'),
              'last_name' =>$request->input('last_name'),
              'email'=>$request->input('email'),
              'status_id'=>$request->input('status'),
              'updated_at'=>date('Y-m-d H:i:s')
          ]);

      return redirect()->route('users.index')->with('success', 'User Successfully Updated.');
  }
}
