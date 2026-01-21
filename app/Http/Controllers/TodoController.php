<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTodoRequest;
use App\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TodoController extends Controller
{
    // List todos
    public function index(): View
    {
        $todos = Todo::orderBy('created_at', 'desc')->paginate(10);

        return view('todos.index', compact('todos'));
    }

    // Show create form
    public function create(): View
    {
        return view('todos.create');
    }

    // Store new todo
    public function store(StoreTodoRequest $request): RedirectResponse
    {
        Todo::create($request->validated());

        return redirect()->route('todos.index')->with('success', 'Todo created.');
    }

    // Show a single todo
    public function show(Todo $todo): View
    {
        return view('todos.show', compact('todo'));
    }

    // Show edit form
    public function edit(Todo $todo): View
    {
        return view('todos.edit', compact('todo'));
    }

    // Update existing todo
    public function update(StoreTodoRequest $request, Todo $todo): RedirectResponse
    {
        $todo->update($request->validated());

        return redirect()->route('todos.index')->with('success', 'Todo updated.');
    }

    // Delete a todo
    public function destroy(Todo $todo): RedirectResponse
    {
        $todo->delete();

        return redirect()->route('todos.index')->with('success', 'Todo deleted.');
    }

    // Toggle completion (optional helper route)
    public function toggle(Todo $todo): RedirectResponse
    {
        $todo->update(['completed' => !$todo->completed]);

        return redirect()->back()->with('success', 'Todo status updated.');
    }
}