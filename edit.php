@extends('layouts.app')

@section('content')
  <div class="row">
    <div class="col-md-8 offset-md-2">
      <h4>Edit Task</h4>
      <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <input type="text" name="title" class="form-control" value="{{ old('title', $task->title) }}" required>
          @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
          <textarea name="description" class="form-control">{{ old('description', $task->description) }}</textarea>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back</a>
      </form>
    </div>
  </div>
@endsection
