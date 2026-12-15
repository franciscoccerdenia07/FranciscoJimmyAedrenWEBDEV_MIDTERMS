@extends('finalstemplate.main')
@section('title', $blog->title)

@section('content')
<div class="container my-4">
    <header class="border-bottom pb-3 mb-4">
        <div class="d-flex flex-wrap small gap-2 mb-3">
         <span class="text-muted">{{ $blog->user->first_name }} {{ $blog->user->last_name }}</span>

            @if ($blog->category)
                <span class="badge bg-secondary">{{ $blog->category->name }}</span><!-- basically if the blog has category then it will show, if nothing, it does not show anything-->
            @endif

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

            <button type="button"
                class="btn btn-sm btn-outline-danger"
                data-bs-toggle="modal"
                data-bs-target="#deleteConfirmModal"
                data-action="{{ route('blogs.deleteComment', $comment->id) }}"
                data-method="DELETE"
                data-title="Delete comment?"
                data-message="Are you sure you want to delete this comment? This action cannot be undone."
                data-button="Delete">
                Delete 
            </button> <!-- we reuse delete button-->
        </div>
        <p class="mb-0 mt-2">{{$comment->comment_details}}</p>
    </div>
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
                <option value="">Please choose user</option>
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

    <x-delete />
</div>
@endsection
