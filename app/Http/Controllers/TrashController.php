<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\UserRequest;

class TrashController extends Controller
{
//     public function getTrash(){
//         Log::info('======TRASH PAGE======');
//         $usertrash=DB::table('trash_user')->get();
//         $blogtrash=DB::table('trash_blog')->get();
//         return view('trash.trash', compact('usertrash','blogtrash'));
//    } MY INITIAL PLAN na transfer sa trash tables then reinsert

    public function index(){
        Log::info('====USER TRASH====');
        $usertrash=User::whereNotNull('deleted_at')->get();
        $blogtrash=Blog::whereNotNull('deleted_at')->get();
        return view('trash.index',compact('usertrash','blogtrash'));
    }

    public function restoreUser($id){
        $user=User::find($id);
        $user->deleted_at=null;
        $user->save();

        return redirect()->route('trash.index');
    }

    public function deleteUser($id)
    {
        $user = User::find($id);
        $user->delete();

        return redirect()->back();
    }
}

