@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Create Task</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('tasks.store') }}" method="POST">
          @csrf
          @include('tasks._form')
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
