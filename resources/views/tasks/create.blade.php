@extends('layout', ['title' => 'Create Task'])

@section('content')
    <h1>Create Task</h1>

    <form method="POST" action="{{ route('tasks.store') }}">
        @csrf

        @include('tasks.form')
    </form>
@endsection