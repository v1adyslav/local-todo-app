@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <h2 class="{{ $todo->completed ? 'text-decoration-line-through text-muted' : '' }}">{{ $todo->title }}</h2>
        <p class="text-muted mb-0">Created {{ $todo->created_at->diffForHumans() }}</p>
    </div>
    <div>
        <a href="{{ route('todos.edit', $todo) }}" class="btn btn-sm btn-outline-primary">Edit</a>
    </div>
</div>

@if($todo->description)
    <div class="mb-4">{{ $todo->description }}</div>
@endif

<form method="POST" action="{{ route('todos.toggle', $todo) }}" class="d-inline">
    @csrf
    <button class="btn btn-{{ $todo->completed ? 'success' : 'secondary' }}">{{ $todo->completed ? 'Mark incomplete' : 'Mark complete' }}</button>
</form>

<form action="{{ route('todos.destroy', $todo) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this todo?');">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger">Delete</button>
</form>

<a href="{{ route('todos.index') }}" class="btn btn-link">Back</a>
@endsection