@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Task List</h1>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create New Task</a>

</div>

<form action="{{ route('tasks.index') }}" method="GET" class="form-inline mb-3">
    <input type="text" name="search" class="form-control mr-2" placeholder="Search by title or status" value="{{ request('search') }}">
    <button type="submit" class="btn btn-secondary">Search</button>
</form>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="thead-dark">
            <tr>
                <th>Title</th>
                <th>Created</th>
                <th>Description</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td>{{ $task->created_at->format('m-d-Y') }}</td>
                <td>
                    @if($task->status === 'Completed')
                    <span class="badge badge-success">Completed</span>
                    @else
                    <span class="badge badge-secondary">Pending</span>
                    @endif
                </td>
                <td class="text-left">
                    <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-outline-info" type="submit">
                            @if($task->status === 'Completed')
                            Mark as Pending
                            @else
                            Mark as Completed
                            @endif
                        </button>
                    </form>
                </td>
                <td class="text-left">
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <button class="btn btn-sm btn-outline-danger" data-toggle="modal" data-target="#confirmDeleteModal" data-id="{{ $task->id }}">
                        Delete
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">No tasks found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $tasks->links() }}

<div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Deletion</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this task?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form action="#" id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#confirmDeleteModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var taskId = button.data('id');
        var action = "{{ url('tasks') }}/" + taskId;
        $('#deleteForm').attr('action', action);
    });
</script>
@endpush