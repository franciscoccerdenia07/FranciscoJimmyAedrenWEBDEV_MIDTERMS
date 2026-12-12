@extends('finalstemplate.main')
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
                        <form action="{{route('users.restoreUser',$utrash->id)}}" method="POST">
                        @csrf
                            <button type="submit" class="btn btn-success">Restore</button>
                        </form>                        
                        <form action="{{route('users.permDeleteUser',$utrash->id)}}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger">Delete Forever</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td>Empty...</td></tr>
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
                    <td>{{$btrash->user->first_name }}{{$btrash->user->last_name }}</td>
                    <td>{{$btrash->deleted_at }}</td>
                    <td>
                        <form action="{{route('blogs.restoreBlog',$btrash->id)}}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success">Restore</button>
                        </form>
                        <form action="{{route('blogs.permDeleteBlog',$btrash->id)}}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger">Delete Forever</button>
                        </form>
                    </td>
                </tr> 
            @empty
                <tr><td>Empty...</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection


