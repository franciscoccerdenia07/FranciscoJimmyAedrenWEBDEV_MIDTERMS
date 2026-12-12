
@extends('template.main')
@section('title', "Form")


@section('content')
    <table class="table">
    <thead>
        <tr>
            <th scope="col">First Name</th>
            <th scope="col">Last Name</th>
            <th scope="col">Middle Name</th>
            <th scope="col">Email</th>
            <th scope="col">Age</th>

            <th scope="col">Status</th> 
        </tr>
    </thead>
    <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{$user->first_name}}</td>
                <td>{{$user->last_name}}</td>
                <td>{{$user->middle_name}}</td>
                <td>{{$user->email}}</td>
                <!--td>{{$user->last_name . ', '. $user->first_name . ' '. $user->middle_name}}</td--> 
                <td>{{$user->last_name }}, {{$user->first_name}} {{$user->middle_name}}</td> 
                <td>{{$user->status->display_name}}</td>
            </tr>
        @empty
        @endforelse
    </tbody>
    </table>
   <a href="/back" class="btn btn-primary">Back</a>
@endsection
