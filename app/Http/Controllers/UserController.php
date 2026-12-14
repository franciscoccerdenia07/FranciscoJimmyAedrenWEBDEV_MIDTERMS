<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Models\Status;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
  /* public function edit($id){
      Log::info('======EDIT/ID PAGE======');
      return view('user.edit', compact('id'));
   
   }    

   public function editNameId($name, $id){
      Log::info('======EDIT/NAME/ID PAGE======');
      return "My Name and ID is: ".$name." ".$id;
   }

   public function addUserView(){

    Log::info('======CREATE PAGE======');
    $statuses=DB::table('statuses')->get();
    return view('user.create', compact('statuses'));
   }

   public function addUser(UserRequest $request){ //UserRequest VALIDATION
       // dd($request);
      //  $request->validate([
      //    'last_name'=>['required', 'min:2','max:10'],//at least 1 character, can do max
      //    'first_name'=>['required'],
      //    'email'=>['required', 'email', 'starts_with:@iskolarngbayan.pup.edu.ph']//can also put 'numeric'
      //  ]);
       $firstName=$request ->input('first_name');
       $middleName=$request ->input('middle_name');
       $lastName=$request ->input('last_name');
       $email=$request ->input('email');
       $birthDate=$request ->input('birth_date');
       $status=$request ->input('status');
//columnsin database refer to
       DB::table('users')->insert([
        "first_name"=> $firstName,
        "middle_name"=> $middleName,
        "last_name"=> $lastName,
        "email"=> $email,
        "birth_date"=> $birthDate,
        "created_at"=> date('Y-m-d H:i:s'),
        "status_id"=> $status

       ]);
       
       
       
       //$result=DB::table('users')->get();//used get() to return the result to our UI in JSON format
        return redirect()->route('users.list'); //redirect and call the ALIASA of our route, if adding paramet add ,$id , goest to function usersView
   }


   public function usersView(){
     // $users=DB::table('users')->get();   
      $users=User::with('status')->whereNull('deleted_at')->get(); //select all fromusers join ON equivalent to status to status_id   USER belong to Status,  look at the column isaw Status_id, says belongs to me status model, the underscore is _id, status_id, that means connection with my status then _ the id from te other table
      return view('user.list',compact('users')); //we calling $users


   }
*/      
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

      return redirect()->route('users.index')->with('success', 'User Successfully Added.');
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

      return redirect()->route('users.index')->with('success', 'User Successfully Updated.');
  }
}
