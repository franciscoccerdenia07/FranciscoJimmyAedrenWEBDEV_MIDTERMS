@extends('finalstemplate.main')
@section('title', 'Trash List')

@section('content')


<div class="container">
    <table class="table table-hover shadow-lg">
        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
@endif
        <colgroup>
            <col style="width: 50%;">
            <col style="width: 20%;">
            <col style="width: 30%;">
        </colgroup>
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
                    <td>{{$utrash->first_name }} {{$utrash->last_name }}</td>
                    <td>{{ \Carbon\Carbon::parse($utrash->deleted_at)->diffForHumans() }}</td> <!--for time/day difference for last deleted, original thought is using DATEDIFF/TIMESTAMPDIFF in MySQL but idk -->
                    <td><!-- apparently this  is builtin in Laravel called carbon-->
                          <div class="row">
                         <div class="col-auto">
                        <form action="{{route('users.restoreUser',$utrash->id)}}" method="POST">
                        @csrf
                            <button type="submit" class="btn btn-success">Restore</button>
                        </form>        
</div>                
                       <div class="col-auto">
                        <form action="{{route('users.permDeleteUser',$utrash->id)}}" method="POST">
                            @csrf
                            <button type="button"class="btn btn-sm btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteConfirmModal"
                                data-action="{{ route('users.permDeleteUser', $utrash->id) }}"
                                data-title="Delete user permanently?"
                                data-message="Are you sure you want to permanently delete this user? Their blogs and comments will also be deleted. This action cannot be undone."
                                data-button="Delete forever">
                                Delete forever
                            </button><!-- reused again delete confirmation dialog-->
                        </form>
</div>
</div>
                    </td>
                </tr>
            @empty
                <tr><td>Empty...</td></tr>
            @endforelse
        </tbody>
    </table>





    <table class="table table-hover shadow-lg">
        <colgroup> <!-- forda 4 columns-->
            <col style="width: 30%;"> 
            <col style="width: 20%;">
            <col style="width: 20%;">
            <col style="width: 30%;">
        </colgroup>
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
                    <td>{{$btrash->user->first_name }} {{$btrash->user->last_name }}</td>
                    <td>{{ \Carbon\Carbon::parse($btrash->deleted_at)->diffForHumans() }}</td>
                    <td>
                        <div class="row">
                         <div class="col-auto">
                        <form action="{{route('blogs.restoreBlog',$btrash->id)}}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success">Restore</button>
                        </form>
</div>
                         <div class="col-auto">
                        <form action="{{route('blogs.permDeleteBlog',$btrash->id)}}" method="POST">
                            @csrf
                            <button type="button"
                                class="btn btn-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteConfirmModal"
                                data-action="{{ route('blogs.permDeleteBlog', $btrash->id) }}"
                                data-title="Delete blog permanently?"
                                data-message="Are you sure you want to permanently delete this blog? This action cannot be undone."
                                data-button="Delete forever">
                                Delete Forever
                            </button> <!-- reused again-->
                        </form>
</div>
</div>
                    </td>
                </tr> 
            @empty
                <tr><td>Empty...</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<x-delete />
@endsection


