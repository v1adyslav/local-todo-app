@extends('layouts.app')

@section('content')
<h2>Edit Todo</h2>

<form method="POST" action="{{ route('todos.update', $todo) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input name="title" value="{{ old('title', $todo->title) }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Description (optional)</label>
        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $todo->description) }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-check mb-3">
        <input name="completed" value="1" class="form-check-input" type="checkbox" id="completed"
               {{ old('completed', $todo->completed) ? 'checked' : '' }}>
        <label class="form-check-label" for="completed">Completed</label>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('todos.index') }}" class="btn btn-link">Cancel</a>
</form>
@endsection