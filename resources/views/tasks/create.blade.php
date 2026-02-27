@extends('layout.app')

@section('content')


<div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        Create New Task
    </h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @include('tasks._form', ['button' => 'Create Task'])
    </form>
</div>

@endsection