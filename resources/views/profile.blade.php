@extends('layout', ['title' => 'Profile'])
@section('content')<h1>Profile</h1><p><strong>Name:</strong> {{ $user?->full_name }}</p><p><strong>Username:</strong> {{ $user?->username }}</p><p><strong>Email:</strong> {{ $user?->email }}</p>@endsection
