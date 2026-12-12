@extends('template.main')
@section('title', 'Blogs List')

@section('content')


<div class="container">
    <table class="table table-hover shadow-lg">
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Description</th>
                <th scope="col">Author</th>
                <th scope="col">Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse($blogs as $blog)
                <tr>
                    <td>{{$blog->title }}</td>
                    <td>{{$blog->description }}</td>
                    <td>{{$blog->user->first_name }} {{ $blog->user->last_name }}</td>
                    <td>{{$blog->created_at }}</td>
                </tr>
            @empty
                <tr><td>No blogs yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection


