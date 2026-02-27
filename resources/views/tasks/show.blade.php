@extends('layout.app')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Task Details
        </h1>

        <a href="{{ route('tasks.index') }}"
           class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
            Back
        </a>
    </div>

    <div class="bg-white shadow-xl rounded-2xl p-8 space-y-6">

        {{-- Title --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-600">Title</h2>
            <p class="text-xl text-gray-800">{{ $task->title }}</p>
        </div>

        {{-- Description --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-600">Description</h2>
            <p class="text-gray-700 mt-2">{{ $task->description }}</p>
        </div>

        {{-- Priority --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-600">Priority</h2>
            <span class="px-3 py-1 rounded-full text-sm
                @if($task->priority === 'high') bg-red-100 text-red-600
                @elseif($task->priority === 'medium') bg-yellow-100 text-yellow-600
                @else bg-green-100 text-green-600
                @endif">
                {{ ucfirst($task->priority) }}
            </span>
        </div>

        {{-- Status --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-600">Status</h2>
            <span class="px-3 py-1 rounded-full text-sm
                @if($task->status === 'completed') bg-green-100 text-green-600
                @elseif($task->status === 'in_progress') bg-blue-100 text-blue-600
                @else bg-gray-100 text-gray-600
                @endif">
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
        </div>

        {{-- Due Date --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-600">Due Date</h2>
            <p class="text-gray-800">
                {{ \Carbon\Carbon::parse($task->due_date)->format('d M Y') }}
            </p>
        </div>

        {{-- Assigned User --}}
        <div>
            <h2 class="text-lg font-semibold text-gray-600">Assigned To</h2>
            <p class="text-gray-800">
                {{ $task->user->name ?? 'N/A' }}
            </p>
        </div>

        {{-- AI Section --}}
        <div class="border-t pt-6">
            <h2 class="text-lg font-semibold text-gray-600 mb-2">
                AI Analysis
            </h2>

            <div class="bg-blue-50 p-4 rounded-lg">
                <p class="text-gray-700 mb-2">
                    <strong>AI Summary:</strong>
                    {{ $task->ai_summary ?? 'Not generated yet.' }}
                </p>

                <p>
                    <strong>AI Suggested Priority:</strong>
                    <span class="font-medium">
                        {{ ucfirst($task->ai_priority ?? 'N/A') }}
                    </span>
                </p>
            </div>
        </div>

        {{-- Edit Button (Policy Protected) --}}
        @can('update', $task)
        <div class="pt-6">
            <a href="{{ route('tasks.edit', $task->id) }}"
               class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Edit Task
            </a>
        </div>
        @endcan

    </div>

</div>

@endsection