@extends('finalstemplate.main')
@section('title', 'Create your blog!')

@section('content')
<div class="container">
    <form action="{{route('blogs.store')}}" method="POST" class="shadow-lg p-4">
     @csrf  
        <div class="mb-3">
            <label for="user_id" class="form-label">Author</label>
            <select id="user_id" name="user_id" class="form-select"> 
                <option selected>Please choose AUTHOR</option>
                @foreach ($users as $user)
                <option value="{{ $user->id }}">{{$user->first_name}} {{$user->last_name }}</option>
                @endforeach
            </select> 
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">CATEGORY</label>
            <select id="category" name="category" class="form-select"> 
                <option selected>Please choose category</option>
                @foreach ($category as $categ)
                <option value="{{ $categ->id }}">{{$categ->name}}</option>
                @endforeach
            </select>
        </div>



        <div class="mb-3">
             <label for="title" class="form-label"> TITLE</label>
            <input type="text" id="title" name="title" class="form-control" placeholder="Write your title here...">
        </div>
        <div class="mb-3">
             <label for="description" class="form-label">DESCRIPTION  </label>
            <input type="text" id="description" name="description" class="form-control"placeholder="Write description here...">
        </div>



    


        <div class="mb-3">
            <label for="user_id" class="form-label">TAGS</label>
                @foreach ($tags as $tag)
                    <input class="form-check-input" type="checkbox" value="{{$tag->id }}" id="tag: {{$tag->id }}" name="tags[]" checked>
                    <label class="form-check-label" for="tag: {{$tag->id }}">{{$tag->name}}</label>
                @endforeach <!--in bootstrap checkboxx/radios -->
        </div>
        


        <div class="mb-3">
            <label for="body" class="form-label">BODY</label>
            <textarea id="body" name="body" class="form-control"></textarea>
        </div>


        <button type="submit" class="btn btn-dark"> Publish blog</button>
    </form>
</div>


@push('scripts')
<script>
    $(document).ready(function() {
        $('#body').summernote({
            placeholder: 'Write blog body here...',
            height:200,
            toolbar:[
                ['style', ['bold', 'italic', 'underline', 'strikethrough']],
                ['misc', ['undo', 'redo']]
            ]
        });
    });
</script>
@endpush

@endsection









