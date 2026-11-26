@extends('layout', ['title' => 'Edit Task'])

@section('content')
    <h1>Edit Task</h1>

    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')

        @include('tasks.form')
    </form>
@endsection