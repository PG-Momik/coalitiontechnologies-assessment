<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Interfaces\ProjectRepositoryInterface;
use App\Interfaces\TaskRepositoryInterface;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepository,
        protected ProjectRepositoryInterface $projectRepository,
        protected TaskService $taskService
    ) {
    }

    public function index(Request $request): View|RedirectResponse
    {
        // Eager load tasks count and completed tasks count for dashboard
        $projects = Project::withCount([
            'tasks',
            'tasks as completed_tasks_count' => function ($query) {
                $query->where('is_completed', true);
            }
        ])->get();

        $selectedProject = null;
        $tasks = collect();

        if ($request->has('project_id') && $request->project_id != "") {
            $projectId = (int) $request->project_id;
            $selectedProject = $this->projectRepository->find($projectId);
            if ($selectedProject) {
                $tasks = $this->taskRepository->getByProject($projectId);
            }
        }

        return view('tasks.index', compact('projects', 'tasks', 'selectedProject'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
            'parent_id' => 'nullable|exists:tasks,id', // Added parent_id validation
        ]);

        // Default priority could be handled here or inside repository/service
        // For simplicity, let's just create it.
        // It helps to put it at the bottom.
        $this->taskService->createTask($validated);

        return redirect()->route('tasks.index', ['project_id' => $request->project_id])
            ->with('success', 'Task created successfully.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $this->taskRepository->update($task, $validated);

        return redirect()->back()->with('success', 'Task updated successfully.');
    }

    public function toggleComplete(Task $task): RedirectResponse
    {
        $this->taskRepository->update($task, ['is_completed' => !$task->is_completed]);
        return redirect()->back()->with('success', 'Task status updated.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->taskRepository->delete($task);

        return redirect()->back()->with('success', 'Task deleted successfully.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:tasks,id',
        ]);

        $this->taskService->reorderTasks($request->input('order'));

        return response()->json(['status' => 'success']);
    }
}
