@extends('finalstemplate.main')
@section('title', 'Create your blog!')

@section('content')
<div class="container">
    <form action="{{route('blogs.store')}}" method="POST" class="shadow-lg p-4">
     @csrf  
        <div class="mb-3">
            <label for="user_id" class="form-label">Author</label>
            <select id="user_id" name="user_id" class="form-select"> 
                <option selected>Please choose author</option>
                @foreach ($users as $user)
                <option value="{{ $user->id }}">{{$user->first_name}} {{$user->last_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
             <label for="title" class="form-label"> Title</label>
            <input type="text" id="title" name="title" class="form-control" placeholder="Write your title here...">
        </div>
        <div class="mb-3">
             <label for="description" class="form-label">Description  </label>
            <input type="text" id="description" name="description" class="form-control"placeholder="Write description here...">
        </div>

        <div class="mb-3">
             <label for="body" class="form-label">Body</label>
            <input type="text" id="body" name="body" class="form-control"placeholder="Write content here.."></input>
        </div>

        <button type="submit" class="btn btn-dark"> Publish blog</button>
    </form>
</div>
@endsection









