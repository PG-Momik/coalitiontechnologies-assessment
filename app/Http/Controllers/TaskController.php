<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Interfaces\ProjectRepositoryInterface;
use App\Interfaces\TaskRepositoryInterface;
use App\Services\TaskService;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function __construct(
        protected TaskRepositoryInterface $taskRepository,
        protected ProjectRepositoryInterface $projectRepository,
        protected TaskService $taskService
    ) {
    }

    public function index(Request $request): View
    {
        $projects = $this->projectRepository->getAll();
        $tasks = collect([]);
        $selectedProject = null;

        if ($request->has('project_id') && $request->project_id) {
            $tasks = $this->taskRepository->getByProject((int) $request->project_id);
            $selectedProject = $projects->find($request->project_id);
        }

        return view('tasks.index', compact('projects', 'tasks', 'selectedProject'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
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
