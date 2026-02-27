@extends('layout.app')

@section('content')

<div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        Edit Task
    </h1>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('tasks._form', ['button' => 'Update Task'])
    </form>
</div>

@endsection