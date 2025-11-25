<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255']);
        Todo::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'notes' => $request->notes,
        ]);
        return back()->with('success', 'Task added.');
    }

    public function update(Request $request, Todo $todo)
    {
        abort_if($todo->user_id !== Auth::id(), 403);
        $request->validate(['title' => 'required|string|max:255']);
        $todo->update($request->only('title', 'notes'));
        return back()->with('success', 'Task updated.');
    }

    public function toggle(Todo $todo)
    {
        abort_if($todo->user_id !== Auth::id(), 403);
        $todo->update(['is_done' => !$todo->is_done]);
        return back();
    }

    public function destroy(Todo $todo)
    {
        abort_if($todo->user_id !== Auth::id(), 403);
        $todo->delete();
        return back()->with('success', 'Task removed.');
    }
}
