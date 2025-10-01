<!DOCTYPE html>
<html>
<head>
    <title>Laravel To-Do List</title>
</head>
<body>
    <h1>📝 To-Do List</h1>

    @if(session('success'))
        <p style="color: green">{{ session('success') }}</p>
    @endif

    {{-- Create Task --}}
    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <input type="text" name="title" placeholder="Enter task" required>
        <button type="submit">Add</button>
    </form>

    {{-- Show validation error --}}
    @error('title')
        <p style="color:red">{{ $message }}</p>
    @enderror

    {{-- Task List --}}
    <ul>
        @forelse($tasks as $task)
            <li>
                <form action="{{ route('tasks.update', $task) }}" method="POST" style="display:inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" style="border:none;background:none;cursor:pointer">
                        @if($task->completed)
                            ✅
                        @else
                            ☐
                        @endif
                    </button>
                </form>
                @if($task->completed)
    <span style="text-decoration: line-through; color: gray;">
        {{ $task->title }}
    </span>
@else
    {{ $task->title }}
@endif



                <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="color:red">🗑️</button>
                </form>
            </li>
        @empty
            <li>No tasks yet!</li>
        @endforelse
    </ul>
</body>
</html>
