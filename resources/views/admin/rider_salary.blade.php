
@extends('layouts.admin')

@section('content')

<div class="container mt-4">

<form>

    <input type="text"
           value="{{ $rider->name }}"
           readonly>

    <input type="number"
           name="salary"
           placeholder="Enter Salary">

    <button class="btn btn-success">
        Save Salary
    </button>

</form>

</div>

@endsection