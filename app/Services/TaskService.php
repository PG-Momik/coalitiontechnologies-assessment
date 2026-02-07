<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\TaskRepositoryInterface;
use Illuminate\Support\Facades\DB;
use App\Models\Task;

class TaskService
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepository
    ) {
    }

    public function reorderTasks(array $orderedIds): void
    {
        DB::transaction(function () use ($orderedIds) {
            foreach ($orderedIds as $index => $id) {
                $task = $this->taskRepository->find((int) $id);
                if ($task) {
                    $this->taskRepository->update($task, ['priority' => $index + 1]);
                }
            }
        });
    }

    public function createTask(array $data): Task
    {
        // Simple pass-through for now, but good for future business logic
        // Could set default priority here if needed.
        if (!isset($data['priority'])) {
            // Logic to put it at the end? Or default 0?
            // Helper logic: max priority + 1
            // For now let's leave it to DB default or frontend.
        }
        return $this->taskRepository->create($data);
    }
}
