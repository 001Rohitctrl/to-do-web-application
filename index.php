@extends('layouts.app')

@section('content')
    <h2>Welcome, {{ strtoupper(Auth::user()->name) }}</h2>
    <h3>Your To-Do List</h3>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input type="text" name="title" placeholder="New Task" required>
        <button type="submit">Add Task</button>
    </form>

    <ul>
        @forelse($tasks as $task)
            <li>
                <span>{{ $task->title }}</span>
                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background-color:#e74c3c;">Delete</button>
                </form>
            </li>
        @empty
            <p class="empty">✨ No tasks yet! Add your first one above.</p>
        @endforelse
    </ul>
@endsection
