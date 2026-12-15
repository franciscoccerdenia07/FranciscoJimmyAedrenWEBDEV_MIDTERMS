@extends('finalstemplate.main')
@section('title', $blog->title)

@section('content')
<div class="container my-4">
    <header class="border-bottom pb-3 mb-4">
        <div class="d-flex flex-wrap small gap-2 mb-3">
         <span class="text-muted">{{ $blog->user->first_name }} {{ $blog->user->last_name }}</span>

            <span class="badge bg-secondary">{{ $blog->category->name }} </span>

            @forelse ($blog->tags as $tag)
                <a href="{{ route('cdl.blogs.index', ['tag' => $tag->id]) }}"class="badge bg-primary text-decoration-none">{{ $tag->name }}</a>
            @empty
                <span class="text-muted small">No tags</span> 
            @endforelse
            <span>{{ $blog->created_at->format('M d, Y') }}</span>
        </div>
    </header>

    <article class="lh-lg">
        {!! $blog->body !!}
    </article>
</div>

<div class="container my-4">
    <h2 class="h4 mb-3">
       Comments ({{$blog->comment->count()}})
    </h2>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @forelse ($blog->comment as $comment)
    <div class="border rounded p-3 mb-2">
        <div class="d-flex justify-content-between align-items-center">
            <div class="fw-semibold">
                {{$comment->user->first_name.' '.$comment->user->last_name.' '}}
                <span class="text-muted fw-normal">{{ \Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}</span> 
            </div>

            <form action="{{ route('blogs.deleteComment', $comment->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">
                    Delete
                </button>
            </form>
        </div>
        <p class="mb-0 mt-2">
            {{$comment->comment_details}}
        </p>
    @empty
        <p class="text-muted">No comments yet.</p>
    @endforelse
</div>


<div class="container my-4">    
    <form action="{{route('blogs.comment',$blog->id)}}" method="POST" class="shadow-lg p-4">
    @csrf
    <div class="mb-3">
            <label for="user_id" class="form-label">Author</label>
            <select id="user_id" name="user_id" class="form-select"> 
                <option selected>Please choose user</option>
                @foreach ($users as $user)
                <option value="{{ $user->id }}">{{$user->first_name}} {{$user->last_name }}</option>
                @endforeach
            </select> 
    </div>

    <div class="mb-3">
            <textarea id="comment" name="comment" class="form-control" placeholder="Put comment here..."></textarea>
    </div>
    
    <button type="submit" class="btn btn-dark">Post Comment</button>
    </form>
</div>
@endsection
