@extends('template.main')
@section('title', 'Trash List')

@section('content')


<div class="container">
    <table class="table table-hover shadow-lg">
        <thead>
            <tr>
                <th scope="col">User Name</th>
                <th scope="col">Date Deleted</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($usertrash as $utrash)
                <tr>
                    <td>{{$utrash->first_name }}{{$utrash->last_name }}</td>
                    <td>{{$utrash->deleted_at }}</td>
                    <td>
                        <li class="nav-item">
                        <a class="nav-link" href="{{route('users.restoreUser')}}">Users</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{route('users.permDeleteUser')}}">Users</a>
                        </li>
                    </td>
                </tr>
            @empty
                <tr><td>Empty. No users deleted yet.</td></tr>
            @endforelse
        </tbody>
    </table>





    <table class="table table-hover shadow-lg">
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Author</th>
                <th scope="col">Date Deleted</th>
                <th scope="col"> Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($blogtrash as $btrash)
                <tr>
                    <td>{{$btrash->title}}</td>
                    <td>{{$btrash->first_name }}{{$utrash->last_name }}</td>
                    <td>{{$btrash->deleted_at }}</td>
                    <td>
                        <li class="nav-item">
                        <a class="nav-link" href="{{route('blogs.restoreBlog')}}">Users</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{route('blogs.permDeleteBlog')}}">Users</a>
                        </li>
                    </td>
                </tr>
            @empty
                <tr><td>Empty. No blogs deleted yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection


