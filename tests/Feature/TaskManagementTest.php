<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_project(): void
    {
        $response = $this->post(route('projects.store'), [
            'name' => 'New Project',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('projects', ['name' => 'New Project']);
    }

    public function test_can_create_task_for_project(): void
    {
        $project = Project::factory()->create(['name' => 'My Project']);

        $response = $this->post(route('tasks.store'), [
            'name' => 'New Task',
            'project_id' => $project->id,
        ]);

        $response->assertRedirect(route('tasks.index', ['project_id' => $project->id]));
        $this->assertDatabaseHas('tasks', [
            'name' => 'New Task',
            'project_id' => $project->id
        ]);
    }

    public function test_tasks_are_listed_for_project(): void
    {
        $project = Project::factory()->create(['name' => 'My Project']);
        $task = Task::create([
            'name' => 'Existing Task',
            'project_id' => $project->id,
            'priority' => 1
        ]);

        $response = $this->get(route('tasks.index', ['project_id' => $project->id]));

        $response->assertStatus(200);
        $response->assertSee('Existing Task');
    }
}
