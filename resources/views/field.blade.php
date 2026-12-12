@extends('template.main')

@section('title', 'Assignment 2 [MIDTERMS]')

@section('content')

<div class="container mt-5">

    <div class="card shadow mx-auto" style="max-width: 600px;">

        <div class="card-header text-center">
            <h2>Input Numbers Field</h2>
        </div>

        <div class="card-body">

            <h4 class="text-center mb-4">Enter Numbers</h4>

            <form method="POST" action="{{ route('compute.submit') }}">
                @csrf

                <div class="form-group mb-3">
                    <label for="firstNum">First Number:</label>
                    <input type="number" id="firstNum" name="firstNum" class="form-control">
                </div>

                <div class="form-group mb-3">
                    <label for="secondNum">Second Number:</label>
                    <input type="number" id="secondNum" name="secondNum" class="form-control">
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-primary">SUBMIT</button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection