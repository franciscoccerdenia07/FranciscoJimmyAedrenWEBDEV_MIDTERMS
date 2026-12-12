<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\UserRequest;

class TrashController extends Controller
{
    public function getTrash(){
        Log::info('======TRASH PAGE======');
        $usertrash=DB::table('trash_user')->get();
        $blogtrash=DB::table('trash_blog')->get();
        return view('trash.trash', compact('usertrash','blogtrash'));
   }
}
