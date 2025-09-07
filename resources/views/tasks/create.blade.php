@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h4>Create Task</h4>

    <form method="POST" action="{{ route('tasks.store') }}">
      @csrf

      <div class="form-group">
        <label for="title">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" id="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="form-group">
        <label for="status">Status <span class="text-danger">*</span></label>
        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
          <option value="Pending" {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
          <option value="Completed" {{ old('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <button class="btn btn-success" type="submit">Create</button>
      <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</div>
@endsection
