<?php

namespace App\Services;

use App\Models\Task;

class AIService
{
    public function generateSummary(Task $task): array
    {
        return [
            'ai_summary' => 'This task requires attention based on description analysis.',
            'ai_priority' => 'high'
        ];
    }
}
