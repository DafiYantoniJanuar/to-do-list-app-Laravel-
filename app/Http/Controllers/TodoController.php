<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $query = Todo::query();

        // 🔍 search
        if ($request->filled('q')) {
            $query->where('title', 'like', '%'.$request->q.'%');
        }

        // 🎯 filter priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $todos = $query->latest()->paginate(5)->withQueryString();

        return view('todos.index', compact('todos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        Todo::create($request->only('title','priority','due_date'));

        return back()->with('success', 'Todo ditambahkan');
    }

    public function toggle(Todo $todo)
    {
        $todo->update(['is_done' => !$todo->is_done]);
        return back();
    }

    public function edit(Todo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, Todo $todo)
    {
        $request->validate([
            'title' => 'required|max:255',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        $todo->update($request->only('title','priority','due_date'));

        return redirect()->route('todos.index')->with('success','Todo diupdate');
    }

    public function destroy(Todo $todo)
    {
        $todo->delete();
        return back();
    }
}
