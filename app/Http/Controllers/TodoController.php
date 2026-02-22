<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TodoController extends Controller
{
    public function index(): View
    {
        $todos = Todo::query()
            ->orderBy('is_completed')
            ->orderByDesc('created_at')
            ->paginate(8);

        return view('todos.index', compact('todos'));
    }

    public function create(): View
    {
        return view('todos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
        ]);

        Todo::create($validated);

        return redirect()
            ->route('todos.index')
            ->with('status', 'Todo created successfully.');
    }

    public function edit(Todo $todo): View
    {
        return view('todos.edit', compact('todo'));
    }

    public function update(Request $request, Todo $todo): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'due_date' => ['nullable', 'date'],
            'is_completed' => ['nullable', 'boolean'],
        ]);

        $todo->update([
            ...$validated,
            'is_completed' => $request->boolean('is_completed'),
        ]);

        return redirect()
            ->route('todos.index')
            ->with('status', 'Todo updated successfully.');
    }

    public function destroy(Todo $todo): RedirectResponse
    {
        $todo->delete();

        return redirect()
            ->route('todos.index')
            ->with('status', 'Todo deleted.');
    }

    public function toggle(Todo $todo): RedirectResponse
    {
        $todo->update([
            'is_completed' => ! $todo->is_completed,
        ]);

        return back()->with(
            'status',
            $todo->is_completed ? 'Todo marked as complete.' : 'Todo marked as pending.'
        );
    }
}
