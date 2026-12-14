@extends('finalstemplate.main')
@section('title', isset($user) ? 'Edit User' : 'Add New User')

@section('content')
<div class="container">
    <form action="{{ isset($user) ? route('myusers.updateuser', $user->id) : route('myusers.submituser')}}" method="POST" class="row g-3 align-items-end mb-4 shadow-lg p-4" novalidate>
    @csrf
    @isset($user)
        @method('PUT')
    @endisset
        <div class="row g-3 mb-3">
            <div class="col-12 col-md-6">
                <label for="first_name" class="form-label">First name</label>
                <input  type="text" 
                        id="first_name" 
                        name="first_name" 
                        value="{{ old('first_name', $user->first_name ?? '')}}"
                        class="form-control @error('first_name') is-invalid @enderror">
                        @error('first_name')
                            <div class = "invalid-feedback">
                                {{$message}}
                            </div>
                        @enderror
            </div>
            <div class="col-12 col-md-6">
                <label for="last_name" class="form-label">Last name</label>
                <input  type="text" 
                        id="last_name" 
                        name="last_name"
                        value="{{ old('last_name', $user->last_name ?? '') }}" 
                        class="form-control @error('last_name') is-invalid @enderror">
                        @error('last_name')
                            <div class = "invalid-feedback">
                                {{$message}}
                            </div>
                        @enderror
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-12">
                <label for="email" class="form-label">Email</label>
                <input  type="email"
                        id="email" 
                        name="email" 
                        value="{{ old('email', $user->email ?? '') }}"
                        class="form-control @error('email') is-invalid @enderror">
                        @error('email')
                            <div class = "invalid-feedback">
                                {{$message}}
                            </div>
                        @enderror
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-12">
                    <label for="exampleLabel" class="form-label mb-0">Label</label>
                    <select name="status" class="form-select" aria-label="Default select example">
                        <option selected></option>
                        @foreach($statuses as $status)
                          <option value="{{$status->id}}">{{$status->name}}</option>
                        @endforeach
                    </select> 
            </div>
        </div>    
        <div class="row g-3">
            <div class="col-12">
                <button type="submit" class="btn btn-dark">
                    {{ isset($user) ? 'Update User' : 'Add User' }}
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm">
            Cancel
            </a>
            </div>
        </div>
    </form>
</div>
@endsection
