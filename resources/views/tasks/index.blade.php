@extends('layout.app')

@section('content')

<div class="max-w-6xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Task List
        </h1>

        @can('create', \App\Models\Task::class)
            <a href="{{ route('tasks.create') }}"
               class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 transition">
                + Create Task
            </a>
        @endcan
    </div>

    <div class="bg-white shadow-xl rounded-2xl overflow-hidden">

        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Title</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Priority</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-4 text-right text-sm font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($tasks as $task)
                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $task->title }}
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-sm rounded-full
                                @if($task->priority === 'high') bg-red-100 text-red-600
                                @elseif($task->priority === 'medium') bg-yellow-100 text-yellow-600
                                @else bg-green-100 text-green-600
                                @endif">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-sm rounded-full
                                @if($task->status === 'completed') bg-green-100 text-green-600
                                @elseif($task->status === 'in_progress') bg-blue-100 text-blue-600
                                @else bg-gray-100 text-gray-600
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-right space-x-2">

                            @can('view', $task)
                                <a href="{{ route('tasks.show', $task->id) }}"
                                   class="text-blue-600 hover:underline text-sm">
                                    View
                                </a>
                            @endcan

                            @can('update', $task)
                                <a href="{{ route('tasks.edit', $task->id) }}"
                                   class="text-indigo-600 hover:underline text-sm">
                                    Edit
                                </a>
                            @endcan

                            @can('delete', $task)
                                <form action="{{ route('tasks.destroy', $task->id) }}"
                                      method="POST"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Are you sure?')"
                                            class="text-red-600 hover:underline text-sm">
                                        Delete
                                    </button>
                                </form>
                            @endcan

                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                            No tasks found.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>

    </div>

    <div class="mt-6">
        {{ $tasks->links() }}
    </div>

</div>

@endsection