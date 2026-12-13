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
        return redirect()->route('trash.index');
    }

    public function deleteUser($id){
        Log::info('====USER DELETED PERMANANTLY====');
        $user=User::find($id);
        $user->delete();
        return redirect()->route('trash.index');
    }




    public function restoreBlog($id){
        Log::info('====BLOG RESTORED===='); //fetch dito ung id na pinass s
        $blog=Blog::find($id);
        $blog->deleted_at=null;
        $blog->save();
        return redirect()->route('trash.index');
    }



    public function deleteBlog($id){
        Log::info('====BLOG DELETED PERMANENTLY====');
        $blog=Blog::find($id);
        $blog->delete();
        return redirect()->route('trash.index');
    }
}







