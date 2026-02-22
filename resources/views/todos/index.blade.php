@extends('layouts.app')

@section('content')
    <h1 class="title">Toto List</h1>
    <p class="subtitle">A clean place to plan, update, and finish your daily tasks.</p>

    <section class="card panel">
        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        <div class="toolbar">
            <strong>{{ $todos->total() }} {{ \Illuminate\Support\Str::plural('task', $todos->total()) }}</strong>
            <a class="btn btn-primary" href="{{ route('todos.create') }}">+ Add Task</a>
        </div>

        @if ($todos->count() === 0)
            <div class="empty">No tasks yet. Add your first one and start building momentum.</div>
        @else
            <div class="grid">
                @foreach ($todos as $todo)
                    <article class="card todo {{ $todo->is_completed ? 'complete' : '' }}">
                        <div>
                            <h2 class="todo-title">{{ $todo->title }}</h2>
                            @if ($todo->description)
                                <p class="desc">{{ $todo->description }}</p>
                            @endif
                            <p class="meta">
                                Created {{ $todo->created_at->diffForHumans() }}
                                @if ($todo->due_date)
                                    • Due {{ $todo->due_date->format('M d, Y') }}
                                @endif
                            </p>
                        </div>

                        <div class="actions">
                            <form action="{{ route('todos.toggle', $todo) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-soft" type="submit">
                                    {{ $todo->is_completed ? 'Undo' : 'Done' }}
                                </button>
                            </form>

                            <a class="btn btn-soft" href="{{ route('todos.edit', $todo) }}">Edit</a>

                            <form action="{{ route('todos.destroy', $todo) }}" method="POST"
                                  onsubmit="return confirm('Delete this todo?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pagination">
                {{ $todos->links() }}
            </div>
        @endif
    </section>
@endsection
