<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Status;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('status')->withCount('blogs');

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

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User moved to trash');
    }
}