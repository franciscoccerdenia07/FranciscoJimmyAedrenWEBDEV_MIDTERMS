@extends('template.main')
@section('title','Edit User')
@section('css')
    <style>
        #emailAddress {
            color:green;
            font-size:40px;
        }


    .register-form{
        background-color:black;
        color:indigo;

    } 

    h1{
        font-style: italic
    }
    </style>
@endsection
@section('content')
<div class="register-form p-3">
    <h1 style ="color: Red; font-family:'BlackPast' "> edit id: {{$id}}</h1> 
    <h1>wow</h1>
    <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Email address</label>
        <input type="email" style = "color: blue"  class="form-control" id="emailAddress" 
        placeholder="name@example.com">
    </div>
    <div class="mb-3">
        <label for="exampleFormControlTextarea1" class="form-label">Example textarea</label>
        <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
    </div>
@endsection


