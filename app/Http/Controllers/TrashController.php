<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\UserRequest;

use App\Models\User;
use App\Models\Blog;

class TrashController extends Controller
{

    public function index(){
        Log::info('====USER TRASH====');
        $usertrash=User::whereNotNull('deleted_at')->get();
        $blogtrash=Blog::whereNotNull('deleted_at')->get();
        return view('trash.trash',compact('usertrash','blogtrash'));
    }

    public function restoreUser($id){
        Log::info('====USER RESTORED====');
        $user=User::find($id); //find basically SELECT * FROM table where id=whatever 
        $user->deleted_at=null; //set its deleted_at column to null 
        $user->save(); //basically update , overall update in table where id is this and set its deleted_at column to not null 
        return redirect()->route('trash.index')->with('success', 'User restored successfully!');
    }

    public function deleteUser($id){
    DB::transaction(function () use ($id) {
        $blogIds = Blog::where('user_id', $id)->pluck('id');
        DB::table('comments')->where('user_id',$id)->orWhereIn('blog_id', $blogIds)->delete();
        DB::table('blog_tag')->whereIn('blog_id',$blogIds)->delete();
        DB::table('blogs')->where('user_id',$id)->delete();
        DB::table('users')->where('id', $id)->delete();
    });

    return redirect()->route('trash.index')->with('success','User and records permanently deleted!');
}




    public function restoreBlog($id){
        Log::info('====BLOG RESTORED===='); //fetch dito ung id na pinass s
        $blog=Blog::find($id);
        $blog->deleted_at=null;
        $blog->save();
        return redirect()->route('trash.index')->with('success','Blog restored successfully!');
    }



   public function deleteBlog($id){
        DB::transaction(function()use ($id) {
            DB::table('comments')->where('blog_id', $id)->delete();
            DB::table('blog_tag')->where('blog_id', $id)->delete();
            DB::table('blogs')->where('id', $id)->delete();
        });

        return redirect()->route('trash.index')->with('success', 'Blog permanently deleted!');
    }
}







