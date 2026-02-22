@extends('layouts.app')

@section('content')
    <h1 class="title">Edit Todo</h1>
    <p class="subtitle">Refine the plan, then get it done.</p>

    <section class="card panel">
        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('todos.update', $todo) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-row">
                <label for="title">Title</label>
                <input id="title" name="title" type="text" value="{{ old('title', $todo->title) }}" required>
            </div>

            <div class="form-row">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description', $todo->description) }}</textarea>
            </div>

            <div class="form-row">
                <label for="due_date">Due Date</label>
                <input id="due_date" name="due_date" type="date"
                       value="{{ old('due_date', optional($todo->due_date)->toDateString()) }}">
            </div>

            <div class="form-row">
                <label class="checkbox" for="is_completed">
                    <input id="is_completed" name="is_completed" type="checkbox" value="1"
                           @checked(old('is_completed', $todo->is_completed))>
                    Mark as completed
                </label>
            </div>

            <div class="toolbar">
                <a class="btn btn-soft" href="{{ route('todos.index') }}">Back</a>
                <button class="btn btn-primary" type="submit">Update Todo</button>
            </div>
        </form>
    </section>
@endsection
