<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Task Board') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Controls -->
            <div class="mb-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                <!-- Project Filter -->
                <form method="GET" action="{{ route('tasks.index') }}" class="flex items-center gap-2">
                    <label for="project_id"
                        class="text-sm font-medium text-gray-700 dark:text-gray-300">Project:</label>
                    <select name="project_id" id="project_id" onchange="this.form.submit()"
                        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600">
                        <option value="">All Projects</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <!-- Actions -->
                <div class="flex gap-2">
                    <!-- Create Project Button -->
                    <div x-data="{ open: false }">
                        <button @click="open = true"
                            class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded inline-flex items-center">
                            <span>+ New Project</span>
                        </button>

                        <!-- Project Modal -->
                        <div x-show="open" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                            <div class="flex items-center justify-center min-h-screen px-4">
                                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                                    @click="open = false"></div>
                                <div
                                    class="relative bg-white dark:bg-gray-800 rounded-lg max-w-lg w-full p-6 shadow-xl">
                                    <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100 mb-4">
                                        Create New Project</h3>
                                    <form action="{{ route('projects.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-4">
                                            <input type="text" name="name" placeholder="Project Name"
                                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600"
                                                required>
                                        </div>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="open = false"
                                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancel</button>
                                            <button type="submit"
                                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Create Task Button -->
                    <div x-data="{ open: false }">
                        <button @click="open = true"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>Add Task</span>
                        </button>

                        <!-- Task Modal -->
                        <div x-show="open" class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
                            <div class="flex items-center justify-center min-h-screen px-4">
                                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                                    @click="open = false"></div>
                                <div
                                    class="relative bg-white dark:bg-gray-800 rounded-lg max-w-lg w-full p-6 shadow-xl">
                                    <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100 mb-4">
                                        Create New Task</h3>
                                    <form action="{{ route('tasks.store') }}" method="POST">
                                        @csrf

                                        <!-- Project Select in Modal -->
                                        <div class="mb-4">
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Project</label>
                                            <select name="project_id"
                                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600"
                                                required>
                                                @foreach($projects as $project)
                                                    <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                                        {{ $project->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if($projects->isEmpty())
                                                <p class="text-red-500 text-xs mt-1">Please create a project first.</p>
                                            @endif
                                        </div>

                                        <div class="mb-4">
                                            <label
                                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Task
                                                Name</label>
                                            <input type="text" name="name" placeholder="Task Name"
                                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600"
                                                required>
                                        </div>

                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="open = false"
                                                class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancel</button>
                                            <button type="submit"
                                                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded"
                                                {{ $projects->isEmpty() ? 'disabled' : '' }}>Create</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Task List -->
            @if($selectedProject || request('project_id'))
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        @if($tasks->isEmpty())
                            <p class="text-gray-500 text-center py-4">No tasks found for this project.</p>
                        @else
                            <ul id="task-list" class="space-y-2">
                                @foreach($tasks as $task)
                                    <li data-id="{{ $task->id }}"
                                        class="bg-gray-50 dark:bg-gray-700 p-4 rounded-md shadow-sm border border-gray-200 dark:border-gray-600 flex justify-between items-center cursor-move hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                                        <div class="flex items-center gap-3">
                                            <span class="text-gray-400 cursor-grab">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 6h16M4 12h16M4 18h16"></path>
                                                </svg>
                                            </span>
                                            <div>
                                                <span class="font-medium">{{ $task->name }}</span>
                                                <span class="text-xs text-gray-500 block">Priority: {{ $task->priority }} |
                                                    {{ $task->created_at->diffForHumans() }}</span>
                                            </div>
                                        </div>
                                        <div class="flex gap-2">
                                            <!-- Edit Button (Modal Trigger) -->
                                            <div x-data="{ open: false }">
                                                <button @click="open = true" class="text-blue-500 hover:text-blue-700">Edit</button>
                                                <!-- Edit Modal -->
                                                <div x-show="open" class="fixed inset-0 z-50 overflow-y-auto"
                                                    style="display: none;">
                                                    <div class="flex items-center justify-center min-h-screen px-4">
                                                        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
                                                            @click="open = false"></div>
                                                        <div
                                                            class="relative bg-white dark:bg-gray-800 rounded-lg max-w-lg w-full p-6 shadow-xl">
                                                            <h3
                                                                class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100 mb-4">
                                                                Edit Task</h3>
                                                            <form action="{{ route('tasks.update', $task) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="mb-4">
                                                                    <input type="text" name="name" value="{{ $task->name }}"
                                                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600"
                                                                        required>
                                                                </div>
                                                                <div class="flex justify-end gap-2">
                                                                    <button type="button" @click="open = false"
                                                                        class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">Cancel</button>
                                                                    <button type="submit"
                                                                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Update</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                                onsubmit="return confirm('Are you sure?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                            </form>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 dark:text-gray-100 text-center">
                        <p class="text-lg">Select a project to view tasks.</p>
                        @if($projects->isEmpty())
                            <p class="text-gray-500 mt-2">Get started by creating a new project.</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- AlpineJS for Modals -->
    <script src="//unpkg.com/alpinejs" defer></script>
</x-app-layout>