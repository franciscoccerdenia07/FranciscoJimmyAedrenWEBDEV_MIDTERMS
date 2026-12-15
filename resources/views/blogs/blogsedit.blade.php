@extends('finalstemplate.main')
@section('title', 'Edit your blog!')

@section('content')
<div class="container">
    <form action="{{route('blogs.blogsupdate',$blog->id)}}" method="POST" class="shadow-lg p-4">
     @csrf 
    @method('PUT') 
        <div class="mb-3">
            <label for="user_id" class="form-label">Author</label>
            <select id="user_id" name="user_id" class="form-select"> 
                <option selected value="{{$blog->user_id}}">{{$blog->user->first_name}} {{$blog->user->last_name}}</option>
                @foreach ($users as $user)
                <option value="{{ $user->id }}">{{$user->first_name}} {{$user->last_name }}</option>
                @endforeach
            </select> 
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <select id="category" name="category" class="form-select"> 
                <option selected value="{{$blog->category_id}}">{{$blog->category->name}}</option>
                @foreach ($category as $categ)
                <option value="{{ $categ->id }}">{{$categ->name}}</option>
                @endforeach
            </select>
        </div>



        <div class="mb-3">
             <label for="title" class="form-label"> Title</label>
            <input type="text" id="title" name="title" class="form-control" value="{{$blog->title}}">
        </div>
        <div class="mb-3">
             <label for="description" class="form-label">Description  </label>
            <input type="text" id="description" name="description" value="{{$blog->description}}" class="form-control">
        </div>

<!--REMOVED placeholders -->

<!--retrieve tags first -->
        <div class="mb-3">
            <label for="user_id" class="form-label">Tags: </label>
               @foreach ($tags as $tag)
                <input type="checkbox" name="tags[]" value="{{ $tag->id }}">
                {{ $tag->name }}
            @endforeach <!--in bootstrap checkboxx/radios -->
        </div>
        


        <div class="mb-3">
            <label for="body" class="form-label">Body</label>
            <textarea id="body" name="body" class="form-control">{{old('body',$blog->body) }}</textarea>
        </div>



        <div class="mt-3">
            <button type="submit" class="btn btn-dark">Save Changes</button>
            <a href="{{ route('cdl.blogs.index') }}" class="btn btn-secondary">Cancel</a>
        </div>

    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#body').summernote({
            placeholder: 'Write blog body here...',
            height:200,
            toolbar:[
            ['style', ['bold', 'italic', 'strikethrough']],
            ['para', ['ul', 'ol', 'blockquote']],
            ['insert', ['link']],
            ['misc', ['undo', 'redo']],
            ['view', ['fullscreen']]
]
        });
    });
</script>
@endpush
@endsection









