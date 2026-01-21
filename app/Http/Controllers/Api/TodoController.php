<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTodoRequest;
use App\Http\Resources\TodoResource;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    // GET /api/todos
    public function index(Request $request)
    {
        $todos = $request->user()->todos()->orderBy('created_at', 'desc')->paginate(15);

        return TodoResource::collection($todos);
    }

    // POST /api/todos
    public function store(StoreTodoRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $todo = Todo::create($data);

        return new TodoResource($todo);
    }

    // GET /api/todos/{todo}
    public function show(Request $request, Todo $todo)
    {
        $this->authorizeTodo($request->user()->id, $todo);

        return new TodoResource($todo);
    }

    // PUT/PATCH /api/todos/{todo}
    public function update(StoreTodoRequest $request, Todo $todo)
    {
        $this->authorizeTodo($request->user()->id, $todo);

        $todo->update($request->validated());

        return new TodoResource($todo);
    }

    // DELETE /api/todos/{todo}
    public function destroy(Request $request, Todo $todo)
    {
        $this->authorizeTodo($request->user()->id, $todo);

        $todo->delete();

        return response()->json(['message' => 'Deleted']);
    }

    // POST /api/todos/{todo}/toggle
    public function toggle(Request $request, Todo $todo)
    {
        $this->authorizeTodo($request->user()->id, $todo);

        $todo->update(['completed' => !$todo->completed]);

        return new TodoResource($todo);
    }

    protected function authorizeTodo($userId, Todo $todo)
    {
        if ($todo->user_id !== $userId) {
            abort(403, 'Unauthorized');
        }
    }
}