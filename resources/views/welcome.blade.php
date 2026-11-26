@extends('layout', ['title' => 'Tasks for Today'])

@section('content')
    <h1>Tasks for Today</h1>
    <p class="muted">{{ today()->format('F j, Y') }}</p>

    @auth
        <a class="button" href="{{ route('tasks.create') }}">New Task</a>
    @endauth

    @if ($tasks->isEmpty())
        <p>No tasks scheduled for today.</p>
    @else
        <table>
            <tr>
                <th>Task</th>
                <th>Status</th>
                <th>Date</th>
            </tr>

            @foreach ($tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>
                    <td>
                        <span class="badge {{ $task->status === 'done' ? 'done' : '' }}">
                            {{ ucfirst($task->status) }}
                        </span>
                    </td>
                    <td>{{ $task->task_date->format('M j, Y') }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection