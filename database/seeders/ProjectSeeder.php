<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $project = Project::create([
            'name' => 'Demo Integration',
        ]);

        $task1 = Task::create([
            'project_id' => $project->id,
            'name' => 'Test Task 1',
            'priority' => 1,
            'is_completed' => false,
        ]);

        Task::create([
            'project_id' => $project->id,
            'parent_id' => $task1->id,
            'name' => 'Subtask 1.1',
            'is_completed' => false,
        ]);

        Task::create([
            'project_id' => $project->id,
            'name' => 'Low Priority Task',
            'priority' => 5,
            'is_completed' => true,
        ]);
    }
}
