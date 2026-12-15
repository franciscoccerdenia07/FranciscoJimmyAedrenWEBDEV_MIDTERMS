@extends('finalstemplate.main')
@section('title', 'Blogs')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('blogs.blogscreate') }}" class="btn btn-dark">New blog</a>
    </div>

    <form method="GET" action="{{ route('cdl.blogs.index') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search blog title...">
        </div>
        <div class="col-md-3">
            <select name="user_id" class="form-select">
                <option value="">All authors</option>
                @foreach ($authors ?? [] as $author)
                    <option value="{{ $author->id }}" {{ request('user_id') == $author->id ? 'selected' : '' }}>
                        {{ $author->first_name }} {{ $author->last_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="category_id" class="form-select">
                <option value="">All categories</option>
                @foreach ($categories ?? [] as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('cdl.blogs.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    @if ($blogs->isEmpty())
        <div class="text-center py-5 text-muted bg-white rounded shadow-sm">
            No blogs found
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach ($blogs as $blog)
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-secondary">{{ $blog->category->name ?? 'Uncategorized' }}</span>
                            </div>
                            <h5 class="card-title">
                                <a href="{{ route('blogs.details', $blog->id) }}" class="text-decoration-none text-dark">
                                    {{ $blog->title }}
                                </a>
                            </h5>
                            <p class="card-text text-muted flex-grow-1">
                                {{ Str::limit($blog->description, 90) }}
                            </p>
                            <div class="small text-muted mb-3">
                                By <strong>{{ $blog->user ? $blog->user->first_name . ' ' . $blog->user->last_name : 'Unknown Author' }}</strong>
                                &middot; {{ $blog->created_at?->format('M d, Y') }}
                            </div>
                            <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                                <a href="{{ route('blogs.blogsedit', $blog->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteConfirmModal"
                                    data-action="{{ route('blogs.destroy', $blog->id) }}"
                                    data-method="DELETE"
                                    data-title="Delete blog?"
                                    data-message="Are you sure you want to delete '{{ $blog->title }}'? This blog will be moved to Trash and can be restored later.">
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-4">
        @if (method_exists($blogs, 'links'))
            {{ $blogs->links() }}
        @endif
    </div>
</div>

<x-delete />
@endsection