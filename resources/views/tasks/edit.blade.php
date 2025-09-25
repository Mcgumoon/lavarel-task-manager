@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header bg-dark text-white">
        <h5 class="mb-0">Edit Task</h5>
      </div>
      <div class="card-body">
        <form action="{{ route('tasks.update', $task) }}" method="POST">
          @csrf
          @method('PUT')
          @include('tasks._form', ['task' => $task])
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
