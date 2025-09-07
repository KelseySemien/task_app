@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <form class="form-inline mb-3" method="GET" action="{{ route('tasks.index') }}">
      <div class="form-group mr-2">
        <input type="text" name="q" class="form-control" placeholder="Search title..." value="{{ request('q') }}">
      </div>

      <div class="form-group mr-2">
        <select name="status" class="form-control">
          <option value="">All Statuses</option>
          <option value="Pending" {{ request('status')=='Pending' ? 'selected' : '' }}>Pending</option>
          <option value="Completed" {{ request('status')=='Completed' ? 'selected' : '' }}>Completed</option>
        </select>
      </div>

      <button class="btn btn-primary mr-2" type="submit">Filter</button>
      <a class="btn btn-secondary" href="{{ route('tasks.index') }}">Reset</a>
    </form>

    @if($tasks->count())
      <div class="list-group">
        @foreach($tasks as $task)
          <div class="list-group-item d-flex justify-content-between align-items-center">
            <div>
              <h5 class="{{ $task->status == 'Completed' ? 'task-completed' : '' }}">{{ $task->title }}</h5>
              <p class="mb-1">{{ \Illuminate\Support\Str::limit($task->description, 150) }}</p>
              <small class="text-muted">Created: {{ $task->created_at->format('M d, Y H:i') }} • Status:
                <span class="badge badge-{{ $task->status == 'Completed' ? 'success' : 'warning' }}">{{ $task->status }}</span>
              </small>
            </div>

            <div class="btn-group">
              <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                @csrf
                @method('PATCH')
                <button class="btn btn-outline-secondary btn-sm" type="submit">
                  {{ $task->status == 'Completed' ? 'Mark Pending' : 'Mark Completed' }}
                </button>
              </form>

              <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary btn-sm">Edit</a>

              <!-- Delete button triggers modal -->
              <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal-{{ $task->id }}">
                Delete
              </button>
            </div>
          </div>

          <!-- Delete Confirmation Modal -->
          <div class="modal fade" id="deleteModal-{{ $task->id }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel-{{ $task->id }}" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Delete Task</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">&times;</button>
                  </div>
                  <div class="modal-body">
                    Are you sure you want to delete "<strong>{{ $task->title }}</strong>"?
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Yes, delete</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        @endforeach
      </div>

      <div class="mt-3">
        {{ $tasks->links() }}
      </div>
    @else
      <p class="text-muted">No tasks found. <a href="{{ route('tasks.create') }}">Create one</a>.</p>
    @endif

  </div>
</div>
@endsection
