<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\User;
use App\Models\Category;

class BlogsController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with(['user', 'category']);

        if ($request->filled('q')) {
            $query->where('title', 'like', "%{$request->q}%");
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('tags.id', $request->tag);
            });
        }

        $blogs = $query->latest()->paginate(9)->withQueryString();
        $authors = User::withTrashed()->orderBy('first_name')->get();
        $categories = Category::orderBy('name')->get();

        return view('blogs.index', compact('blogs', 'authors', 'categories'));
    }

    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        return redirect()->route('cdl.blogs.index')->with('success', 'Blog moved to trash');
    }
}