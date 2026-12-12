@extends('template.main')
@section('title', 'Users List')

@section('content')
<div class="container">
    <form action="{{route('myusers.store')}}" method="POST" class="row g-3 align-items-end mb-4 shadow-lg p-4">
    @csrf
        <div class="col-12 col-md-3">
            <label for="first_name" class="form-label">First name</label>
            <input type="text" id="first_name" name="first_name" class="form-control">
        </div>
        <div class="col-12 col-md-3">
            <label for="last_name" class="form-label">Last name</label>
            <input type="text" id="last_name" name="last_name" class="form-control">
        </div>
        <div class="col-12 col-md-4">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control">
        </div>
        <div class="col-12 col-md-2">
             <button type="submit" class="btn btn-dark">Save user</button>
        </div>
    </form>
    <table class="table table-hover">
            <thead>
                <tr>
                <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Blogs</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{$user-> first_name }} {{$user-> last_name }}</td>
                        <td>{{$user-> email}}</td>
                        <td><span class="badge text-bg-primary">{{ $user->blogs->count()}} posts</span></td>
                        <td><a href="{{ route('myusers.edituser', $user) }}" class="btn btn-sm btn-outline-dark">Edit</a></td>
                    </tr>
                @empty
                    <tr><td>No users yet.</td></tr>
                @endforelse
        </tbody>
    </table>
</div>
@endsection
