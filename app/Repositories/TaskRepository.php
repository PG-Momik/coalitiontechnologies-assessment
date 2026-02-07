<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\TaskRepositoryInterface;
use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

class TaskRepository implements TaskRepositoryInterface
{
    public function getByProject(int $projectId): Collection
    {
        return Task::where('project_id', $projectId)
            ->whereNull('parent_id') // Only top-level tasks
            ->with([
                'children' => function ($query) {
                    $query->orderBy('priority', 'asc'); },
                'children.children' => function ($query) {
                    $query->orderBy('priority', 'asc'); },
                'children.children.children' => function ($query) {
                    $query->orderBy('priority', 'asc'); },
                'children.children.children.children' => function ($query) {
                    $query->orderBy('priority', 'asc'); },
                'children.children.children.children.children' => function ($query) {
                    $query->orderBy('priority', 'asc'); },
            ])
            ->orderBy('priority', 'asc') // Priority #1 is top, so ascending
            ->get();
    }

    public function find(int $taskId): ?Task
    {
        return Task::with('children')->find($taskId);
    }

    public function create(array $data): Task
    {
        // Default priority to end of list if not provided?
        // Logic might be better in Service or Observer.
        // For now, simple create.
        return Task::create($data);
    }

    public function update(Task $task, array $data): bool
    {
        return $task->update($data);
    }

    public function delete(Task $task): bool
    {
        return $task->delete();
    }
}
