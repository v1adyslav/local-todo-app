@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="mb-0">Todos</h1>
    <a href="{{ route('todos.create') }}" class="btn btn-primary">New Todo</a>
</div>

@if($todos->count())
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Done</th>
                <th>Title</th>
                <th>Created</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($todos as $todo)
            <tr>
                <td>
                    <form method="POST" action="{{ route('todos.toggle', $todo) }}">
                        @csrf
                        <button class="btn btn-sm {{ $todo->completed ? 'btn-success' : 'btn-outline-secondary' }}">
                            {{ $todo->completed ? 'Yes' : 'No' }}
                        </button>
                    </form>
                </td>
                <td>
                    <a href="{{ route('todos.show', $todo) }}" class="{{ $todo->completed ? 'text-decoration-line-through text-muted' : '' }}">
                        {{ $todo->title }}
                    </a>
                    @if($todo->description)
                        <div class="small text-muted">{{ \Illuminate\Support\Str::limit($todo->description, 80) }}</div>
                    @endif
                </td>
                <td>{{ $todo->created_at->diffForHumans() }}</td>
                <td class="text-end">
                    <a href="{{ route('todos.edit', $todo) }}" class="btn btn-sm btn-outline-primary">Edit</a>

                    <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Delete this todo?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $todos->links() }}
@else
    <div class="alert alert-info">No todos yet. <a href="{{ route('todos.create') }}">Create one</a>.</div>
@endif
@endsection