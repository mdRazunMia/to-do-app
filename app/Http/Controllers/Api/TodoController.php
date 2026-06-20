<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use App\Models\Todo;
use App\Http\Resources\TodoResource;

class TodoController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Return only the authenticated user's todos
        $todos = $request->user()->todos()->latest()->get();
        return TodoResource::collection($todos);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255|not_regex:/^[0-9]+$/',
            'description' => 'nullable|string',
        ]);
        $todo = $request->user()->todos()->create($validated);
        return new TodoResource($todo);
    }

    /**
     * Display the specified resource.
     */
    public function show($id, Request $request)
    {
        $todo = Todo::findOrFail($id);
        $this->authorize('view', $todo);
        return new TodoResource($todo);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $todo = Todo::findOrFail($id);
        $this->authorize('update', $todo);
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255|not_regex:/^[0-9]+$/',
            'description' => 'nullable|string',
            'completed' => 'boolean',
        ]);
        $todo->update($validated);
        return new TodoResource($todo);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id, Request $request)
    {
        $todo = Todo::findOrFail($id);
        $this->authorize('delete', $todo);
        $todo->delete();
        return response()->json(['message' => 'Todo deleted successfully.']);
    }
}
