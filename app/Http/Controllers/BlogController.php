<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogRequest;
use App\Http\Requests\CommentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Blog;
use App\Models\User;
use App\Models\Tag;
use App\Models\Category;
use App\Models\Comment;

class BlogController extends Controller{
    public function index(Request $request)
    {
        $query = Blog::with(['user', 'category'])->whereNull('deleted_at');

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
         $authors = User::whereNull('deleted_at')->get();
        $categories = Category::orderBy('name')->get();

        return view('blogs.index', compact('blogs', 'authors', 'categories'));
    }



    public function create(){//BEFORE CREATING BLOG
        Log::info('======BLOG CREATE PAGE======');
        $users = User::whereNull('deleted_at')->get();
        $tags=Tag::get();
        $category=Category::get();
        return view('blogs.blogscreate', compact('users','tags','category'));
    }
    public function store(BlogRequest $request){ //AFTERCREATING NEW BLOG
        Log::info("Created a blog");
        $blog_id=DB::table('blogs')->insertGetId([ // gets id of the new created blog
            'user_id'=> $request->input('user_id'),
            'category_id'=> $request->input('category')?: null,
            'title'=> $request->input('title'),
            'description'=> $request->input('description'),
            'body'=> $request->input('body'),
            'created_at'=>date('Y-m-d H:i:s'),
            'updated_at'=>date('Y-m-d H:i:s')
        ]);
        Log::info("Inserted values to blog table");

        foreach($request->input('tags',[]) as $tag_id){ //loops through the array tags selected and insert, as well as the new blog id
            DB::table('blog_tag')->insert([
                'blog_id'=>$blog_id,
                'tag_id'=>$tag_id
            ]);
        }
        Log::info('=====Done creating blog=====');
        return redirect()->route('cdl.blogs.index')->with('success', 'Blog published successfully!');;
        
        }
    


        public function editBlog($id){
            Log::info('======EDIT BLOG======');
            $users = User::whereNull('deleted_at')->get();
            $tags=Tag::get();
            $category=Category::get();
            $blog=Blog::whereNull('deleted_at')->find($id);
        return view('blogs.blogsedit',compact('blog','users','tags','category'));
          
        }

        public function updateBlog(BlogRequest $request, Blog $blog){
                $blog->update([
                'user_id' => $request->input('user_id'),
                'category_id' => $request->input('category')?: null,
                'title' => $request->input('title'),
                'description' => $request->input('description'),
                'body' => $request->input('body'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            $blog->tags()->sync($request->input('tags'  , [])); 

            Log::info("====EDITED/UPDATED BLOG====");
            return redirect()->route('cdl.blogs.index')->with('success', 'Blog updated successfully!');;
        }

        public function details(Blog $blog) {
            $blog -> load(['comment'=>function ($query) {$query->latest();}, 'tags', 'user', 'category']); //its a requirement to order the comments by latest so...
            $users = User::get();
            return view('blogs.details', compact('blog', 'users'));
        }
        public function deleteComment($id){
            DB::table('comments')->where('id', $id)->delete();
            return back()->with('success', 'Comment deleted successfully.');
    }
        public function comment(CommentRequest $request, Blog $blog){
           DB::table('comments')->insert([
                'user_id'=> $request->input('user_id'),
                'blog_id'=> $blog -> id,
                'comment_details'=> $request->input('comment'),
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            return back()->with('success', 'Comment posted successfully!');
        }


       public function destroy($id){
        $blog = Blog::whereNull('deleted_at')->find($id);
        $blog->deleted_at = now();
        $blog->save();
        return redirect()->route('cdl.blogs.index')->with('success', 'Blog moved to trash');
}
    
}