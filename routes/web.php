<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/todos', App\Http\Controllers\TodoController::class);

// Optional toggle route for marking complete/incomplete
Route::post('todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');

/*
|--------------------------------------------------------------------------
| SPA route (serves the built React app from public/spa)
|--------------------------------------------------------------------------
|
| After you run the frontend build (npm run build), Vite will output the
| production files into public/spa. This route serves public/spa/index.html
| for any /app/* path so client-side routing works.
|
*/
Route::get('/app/{path?}', function () {
    $index = public_path('spa/index.html');
    if (file_exists($index)) {
        return response()->file($index);
    }

    // If the SPA hasn't been built yet, redirect to the server-rendered UI.
    return redirect()->route('todos.index');
})->where('path', '.*');
