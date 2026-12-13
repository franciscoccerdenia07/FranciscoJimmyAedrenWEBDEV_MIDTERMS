@extends('template.main')
@section('title', $blog->title)

@section('content')
<div class="container my-4">
    <header class="border-bottom pb-3 mb-4">
        <div class="d-flex flex-wrap small gap-2 mb-3">
            <span> <strong>{{ $blog->user->first_name }} {{ $blog->user->last_name }}</strong> </span>
            @forelse ($blog->tags as $tag)
                <span class="badge rounded-pill text-bg-primary">{{ $tag->name }}</span>
            @empty
                <span class="text-muted small">No tags</span>    
            @endforelse
            <span>{{ $blog->created_at->format('M d, Y') }}</span>
        </div>
    </header>

    <article class="lh-lg">
        {!! nl2br(e($blog->body)) !!}
    </article>
</div>
@endsection
