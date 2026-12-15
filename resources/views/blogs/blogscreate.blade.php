@extends('finalstemplate.main')
@section('title', 'Create your blog!')

@section('content')
<div class="container">
    <form action="{{route('blogs.store')}}" method="POST" class="shadow-lg p-4">
     @csrf  
        <div class="mb-3">
            <label for="user_id" class="form-label">Author</label>
            <select id="user_id" name="user_id" class="form-select">
            <option value="">Please choose AUTHOR</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->first_name }} {{ $user->last_name }}
                </option>
            @endforeach
        </select>
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <select id="category" name="category" class="form-select">
            <option value="">No category</option>
            @foreach ($category as $categ)
                <option value="{{ $categ->id }}" {{ old('category') == $categ->id ? 'selected' : '' }}>
                    {{ $categ->name }}
                </option>
            @endforeach
        </select>
        </div>



        <div class="mb-3">
             <label for="title" class="form-label">Title</label>
           <input type="text"name="title" class="form-control @error('title') is-invalid @enderror"value="{{ old('title') }}">
            @error('title')
                <div class="text-danger">{{$message}}</div>
            @enderror
        </div>

        
        <div class="mb-3">
             <label for="description" class="form-label">Description  </label>
            <input type="text" id="description" name="description" class="form-control @error('description') is-invalid @enderror"placeholder="Write description here...">
             @error('description')
                <div class="text-danger">{{$message }}</div>
            @enderror
        </div>



    


        <div class="mb-3">
            <label for="user_id" class="form-label">Tags: </label>
                @foreach ($tags as $tag)
                    <input class="form-check-input" type="checkbox" value="{{$tag->id }}" id="tag: {{$tag->id }}" name="tags[]" >
                    <label class="form-check-label" for="tag: {{$tag->id }}">{{$tag->name}}</label>
                @endforeach <!--in bootstrap checkboxx/radios -->
        </div>
        


        <div class="mb-3">
            <label for="body" class="form-label">Body</label>
            <textarea id="body"name="body" class="form-control @error('body') is-invalid @enderror">{{ old('body') }}</textarea>
            @error('body')
                <div class="text-danger">{{ $message }}</div>
            @enderror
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









