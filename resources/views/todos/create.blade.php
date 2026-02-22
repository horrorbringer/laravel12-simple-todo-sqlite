@extends('layouts.app')

@section('content')
    <h1 class="title">Create Todo</h1>
    <p class="subtitle">Capture what matters now and keep moving.</p>

    <section class="card panel">
        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('todos.store') }}" method="POST">
            @csrf

            <div class="form-row">
                <label for="title">Title</label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" required>
            </div>

            <div class="form-row">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
            </div>

            <div class="form-row">
                <label for="due_date">Due Date</label>
                <input id="due_date" name="due_date" type="date" value="{{ old('due_date') }}">
            </div>

            <div class="toolbar">
                <a class="btn btn-soft" href="{{ route('todos.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Save Todo</button>
            </div>
        </form>
    </section>
@endsection
