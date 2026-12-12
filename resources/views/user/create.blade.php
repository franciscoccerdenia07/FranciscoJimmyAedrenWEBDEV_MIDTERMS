@extends('template.main')

@section('title', 'Create Page')

@section('css')
    <!--<link rel="stylesheet" href="{{ asset('resources/css/custom-design.css') }}"> -->
@endsection


@section('content')


    <h1>Create Page</h1>

    <i class="bi bi-align-center"></i>

    <div class="btn-group" role="group" aria-label="Basic example">
        <button type="button" class="btn-solid theme-primary">Left</button>
        <button type="button" class="btn-solid theme-primary">Middle</button>
        <button type="button" class="btn-solid theme-primary">Right</button>
    </div>

  
        <button type="button" class="btn btn-primary"><i class="bi bi-align-center" style="color:red; font-size: 20px;"></i>Primary</button>

    <div class="row">
        <div class="col-12 col-sm-10 col-md-8 col-lg-6">

        @foreach($errors->all() as $error)
            <div class="alert alert-danger">{{$error}}</div>

        @endforeach
            <form method="POST" action="{{route('user.submit')}}">
                @csrf
                <div class= "form-group">
                    <label for="exampleInputLastName" class="form-label mb-0">Last Name<span class="text-danger"> * </span></label>
                    <input type="lastname" class="form-control"id="exampleInputLastName" name="last_name"  required placeholder="">
                </div>

                <div class= "form-group">
                    <label for="exampleInputFirstName" class="form-label mb-0">First Name<span class="text-danger"> * </span></label>
                    <input type="firstname" class="form-control"id="exampleInputFirstName" name="first_name" required placeholder="">
                </div>

                <div class= "form-group">
                    <label for="exampleInputMiddleName" class="form-label mb-0">Middle Name<span class="text-danger"> * </span></label>
                    <input type="middlename" class="form-control"id="exampleInputMiddleName" name="middle_name"required placeholder="">
                </div>

                <div class= "form-group">
                    <label for="exampleInputEmail" class="form-label mb-0">Email<span class="text-danger"> * </span></label>
                    <input type="email" class="form-control"id="exampleInputEmail" name="email"required placeholder="">
                </div>

                <div class= "form-group">
                    <label for="exampleInputBirthdate" class="form-label mb-0">Birthdate<span class="text-danger"> * </span></label>
                    <input type="date" class="form-control"id="exampleInputBirthdate" name="birth_date"required placeholder="">
                </div>


                <div class="form-group">
                    <label for="exampleLabel" class="form-label mb-0">Label</label>
                    <select name="status" class="form-select" aria-label="Default select example">
                        <option selected></option>
                        @foreach($statuses as $status)
                          <option value="{{$status->id}}">{{$status->display_name}}</option>

        

                        @endforeach
                    </select>    
                </div>
                
                
                <div class= "form-group">
                    <button type="suubmit" class "btn btn-primary"> Submit</button>                    
                </div>
            

            </form>
        </div>
        <!--div class="bg-danger col-4 col-sm-4 col-md-4 col-lg-4">Div2</div>
        <div class="bg-warning col-4 col-sm-4 col-md-4 col-lg-4">Div3</div>
    </div>-->

@endsection