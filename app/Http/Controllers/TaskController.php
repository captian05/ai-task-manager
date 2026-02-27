<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\TaskService;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    protected TaskService $taskService;
    protected TaskRepositoryInterface $taskRepository;

    public function __construct(
        TaskService $taskService,
        TaskRepositoryInterface $taskRepository
    ) {
        $this->taskService = $taskService;
        $this->taskRepository = $taskRepository;

        $this->authorizeResource(Task::class, 'task');
    }

    /*
    |--------------------------------------------------------------------------
    | WEB METHODS
    |--------------------------------------------------------------------------
    */

    public function dashboard()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $query = Task::query();
        } else {
            $query = Task::where('assigned_to', $user->id);
        }

            $data = [
                'total' => $query->count(),
                'completed' => (clone $query)->where('status', 'completed')->count(),
                'pending' => (clone $query)->where('status', 'pending')->count(),
                'high_priority' => (clone $query)->where('priority', 'high')->count(),
            ];

        return view('dashboard.index', compact('data'));
    }
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $tasks = $this->taskRepository->all();
        } else {
            $tasks = $this->taskRepository->all([
                'assigned_to' => $user->id
            ]);
        }

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(StoreTaskRequest $request)
    {
        $this->taskService->store($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->taskService->update($task->id, $request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $this->taskRepository->delete($task->id);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | API METHODS
    |--------------------------------------------------------------------------
    */

    public function apiIndex(): JsonResponse
    {
        $user = Auth::user();

        $tasks = $user->role === 'admin'
            ? $this->taskRepository->all()
            : $this->taskRepository->all(['assigned_to' => $user->id]);

        return response()->json(
            TaskResource::collection($tasks),
            200
        );
    }

    public function apiStore(StoreTaskRequest $request): JsonResponse
    {
        $task = $this->taskService->store($request->validated());

        return response()->json(
            new TaskResource($task),
            201
        );
    }

    public function updateStatus(Request $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed'
        ]);

        $updated = $this->taskRepository->update($task->id, [
            'status' => $request->status
        ]);

        return response()->json(
            new TaskResource($updated),
            200
        );
    } 

    public function getAISummary(Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        return response()->json([
            'ai_summary' => $task->ai_summary,
            'ai_priority' => $task->ai_priority,
        ], 200);
    }
}