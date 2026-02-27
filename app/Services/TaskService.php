<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Repositories\Contracts\TaskRepositoryInterface;
use App\Models\Task;

class TaskService
{
    protected TaskRepositoryInterface $repo;
    protected AIService $aiService;

    public function __construct(
        TaskRepositoryInterface $repo,
        AIService $aiService
    ) {
        $this->repo = $repo;
        $this->aiService = $aiService;
    }

    public function store(array $data): Task
    {
        return DB::transaction(function () use ($data) {

            $task = $this->repo->create($data);

            $aiData = $this->aiService->generateSummary($task);

            return $this->repo->update($task->id, $aiData);
        });
    }

    public function update(int $id, array $data): Task
    {
        return DB::transaction(function () use ($id, $data) {

            $task = $this->repo->update($id, $data);

            // Regenerate AI summary after update
            $aiData = $this->aiService->generateSummary($task);

            return $this->repo->update($task->id, $aiData);
        });
    }

    public function delete(int $id): bool
    {
        return $this->repo->delete($id);
    }
}