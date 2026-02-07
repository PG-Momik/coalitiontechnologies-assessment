<x-app-layout>
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-space-8">
        <!-- Sidebar / Filter Area -->
        <div class="lg:col-span-1 space-y-space-6">
            <!-- Project Selection Module -->
            <aside
                class="bg-surface rounded-surface p-space-6 border-2 border-dashed border-neutral-200 shadow-2 hover:shadow-3 transition-shadow duration-normal">
                <h3 class="font-display text-sm text-secondary uppercase tracking-widest mb-space-4">Projects</h3>

                <!-- Project Selection - Custom Dropdown -->
                <div x-data="{ 
                        open: false, 
                        selected: '{{ $selectedProject ? $selectedProject->name : '// ALL PROJECTS' }}' 
                    }" class="relative mb-space-6">
                    <button @click="open = !open" @click.away="open = false"
                        class="w-full flex items-center justify-between bg-element text-primary border border-neutral-200 rounded-element px-space-4 py-space-3 font-body focus:outline-none focus:ring-2 focus:ring-accent focus:border-accent transition-all duration-fast shadow-1 hover:shadow-hover cursor-pointer">
                        <span x-text="selected.toUpperCase()"></span>
                        <svg class="w-4 h-4 text-secondary transition-transform duration-fast"
                            :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <div x-show="open" x-cloak x-transition.opacity.duration.fast
                        class="absolute z-50 mt-space-2 w-full bg-surface rounded-element border border-neutral-200 shadow-3 overflow-hidden max-h-60 overflow-y-auto">
                        <a href="{{ route('tasks.index') }}"
                            class="block px-space-4 py-space-3 text-sm text-secondary hover:bg-element hover:text-primary transition-colors cursor-pointer border-b border-neutral-200">
                            // ALL PROJECTS
                        </a>
                        @foreach($projects as $project)
                            <a href="{{ route('tasks.index', ['project_id' => $project->id]) }}"
                                class="block px-space-4 py-space-3 text-sm text-secondary hover:bg-element hover:text-primary transition-colors cursor-pointer {{ request('project_id') == $project->id ? 'bg-element/50 text-accent font-bold' : '' }}">
                                {{ strtoupper($project->name) }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div x-data="{ open: false }">
                    <button @click="open = true"
                        class="w-full bg-transparent text-accent border border-accent/30 hover:bg-accent/10 px-space-4 py-space-3 rounded-element font-body font-bold text-sm transition-all duration-fast flex items-center justify-center gap-space-2 uppercase tracking-wide cursor-pointer whitespace-nowrap shadow-sm hover:shadow-md">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        <span>Initialize Project</span>
                    </button>

                    <!-- Project Modal -->
                    <div x-show="open" x-cloak class="relative z-50">
                        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-canvas/80 backdrop-blur-sm">
                        </div>
                        <div class="fixed inset-0 z-10 overflow-y-auto">
                            <div class="flex min-h-full items-center justify-center p-space-4">
                                <div x-show="open" x-transition.scale @click.away="open = false"
                                    class="relative transform overflow-hidden rounded-surface bg-surface border border-neutral-200 shadow-4 transition-all sm:w-full sm:max-w-md p-space-6">
                                    <h3 class="font-display text-xl text-primary font-bold mb-space-4">New Project
                                        Protocol</h3>
                                    <form action="{{ route('projects.store') }}" method="POST">
                                        @csrf
                                        <div class="mb-space-6">
                                            <label
                                                class="block text-secondary text-xs uppercase tracking-wider mb-space-2">Project
                                                Designation</label>
                                            <input type="text" name="name"
                                                class="w-full bg-element text-primary border border-neutral-200 rounded-element px-space-4 py-space-3 font-body focus:outline-none focus:ring-2 focus:ring-accent transition-all duration-fast"
                                                placeholder="Enter project name..." required>
                                        </div>
                                        <div class="flex justify-end gap-space-3">
                                            <button type="button" @click="open = false"
                                                class="bg-transparent text-secondary hover:text-primary px-space-4 py-space-2 rounded-element font-body text-sm transition-colors duration-fast">ABORT</button>
                                            <button type="submit"
                                                class="bg-accent text-accent-contrast px-space-6 py-space-2 rounded-element font-body font-bold text-sm shadow-2 hover:shadow-hover hover:-translate-y-0.5 transition-all duration-fast">EXECUTE</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        <!-- Main Task Interface -->
        <div class="lg:col-span-3">
            <div class="flex items-center justify-between mb-space-8">
                <div>
                    <h2 class="font-display text-3xl font-bold text-primary tracking-tight">
                        @if($selectedProject)
                            {{ $selectedProject->name }}
                        @elseif(request('project_id'))
                            tasks
                        @else
                            SYSTEM OVERVIEW
                        @endif
                    </h2>
                    <p class="text-secondary font-body mt-space-1">Active Task Management Protocols</p>
                </div>

                @if($projects->isNotEmpty())
                    <div x-data="{ open: false }">
                        <button @click="open = true"
                            class="bg-accent text-accent-contrast px-space-6 py-space-3 rounded-element font-body font-bold shadow-2 hover:shadow-hover hover:-translate-y-0.5 transition-all duration-fast flex items-center gap-space-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                                </path>
                            </svg>
                            ADD TASK
                        </button>

                        <!-- Task Modal -->
                        <div x-show="open" x-cloak class="relative z-50">
                            <div x-show="open" x-transition.opacity class="fixed inset-0 bg-canvas/80 backdrop-blur-sm">
                            </div>
                            <div class="fixed inset-0 z-10 overflow-y-auto">
                                <div class="flex min-h-full items-center justify-center p-space-4">
                                    <div x-show="open" x-transition.scale @click.away="open = false"
                                        class="relative transform overflow-hidden rounded-surface bg-surface border border-neutral-200 shadow-4 transition-all sm:w-full sm:max-w-lg p-space-6">
                                        <h3 class="font-display text-xl text-primary font-bold mb-space-6">Initialize New
                                            Task</h3>
                                        <form action="{{ route('tasks.store') }}" method="POST">
                                            @csrf
                                            <div class="mb-space-5">
                                                <label
                                                    class="block text-secondary text-xs uppercase tracking-wider mb-space-2">Target
                                                    Project</label>
                                                <select name="project_id"
                                                    class="w-full bg-element text-primary border border-neutral-200 rounded-element px-space-4 py-space-3 font-body focus:outline-none focus:ring-2 focus:ring-accent transition-all duration-fast"
                                                    required>
                                                    @foreach($projects as $project)
                                                        <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                                            {{ $project->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-space-6">
                                                <label
                                                    class="block text-secondary text-xs uppercase tracking-wider mb-space-2">Task
                                                    Parameters</label>
                                                <textarea name="name" rows="3"
                                                    class="w-full bg-element text-primary border border-neutral-200 rounded-element px-space-4 py-space-3 font-body focus:outline-none focus:ring-2 focus:ring-accent transition-all duration-fast"
                                                    placeholder="Define task objective..." required></textarea>
                                            </div>
                                            <div class="flex justify-end gap-space-3">
                                                <button type="button" @click="open = false"
                                                    class="bg-transparent text-secondary hover:text-primary px-space-4 py-space-2 rounded-element font-body text-sm transition-colors duration-fast">CANCEL</button>
                                                <button type="submit"
                                                    class="bg-accent text-accent-contrast px-space-6 py-space-2 rounded-element font-body font-bold text-sm shadow-2 hover:shadow-hover hover:-translate-y-0.5 transition-all duration-fast">CONFIRM</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            @if($selectedProject || request('project_id'))
                <div class="bg-surface/50 rounded-surface border border-neutral-200 shadow-1 overflow-hidden p-space-1">
                    @if($tasks->isEmpty())
                        <div class="flex flex-col items-center justify-center py-space-12 px-space-4 text-center">
                            <div
                                class="w-20 h-20 bg-element rounded-full flex items-center justify-center mb-space-6 shadow-inset">
                                <svg class="w-10 h-10 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="font-display text-lg font-bold text-primary">NO ACTIVE PROTOCOLS</h3>
                            <p class="mt-space-2 text-secondary max-w-sm">No tasks assigned to this project sector. Initialize a
                                new task to begin operations.</p>
                        </div>
                    @else
                        <ul id="task-list" class="divide-y divide-neutral-200">
                            @foreach($tasks as $task)
                                <li data-id="{{ $task->id }}"
                                    class="group flex items-start gap-space-4 p-space-5 hover:bg-element transition-colors duration-fast cursor-move rounded-element mx-space-1 my-space-1">
                                    <!-- Drag Handle -->
                                    <div class="pt-space-1 text-neutral-500 group-hover:text-accent cursor-grab transition-colors">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 8h16M4 16h16"></path>
                                        </svg>
                                    </div>

                                    <!-- Content -->
                                    <div class="flex-1 min-w-0">
                                        <p class="font-body text-base font-medium text-primary leading-relaxed">{{ $task->name }}
                                        </p>
                                        <div class="flex items-center gap-space-3 mt-space-2">
                                            <span
                                                class="inline-flex items-center rounded-element bg-neutral-100 px-space-2 py-0.5 text-xs font-bold text-neutral-700 uppercase tracking-wider">Priority:
                                                {{ $task->priority }}</span>
                                            <span
                                                class="text-xs text-secondary font-mono">{{ $task->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div
                                        class="flex items-center gap-space-2 opacity-0 group-hover:opacity-100 transition-opacity duration-fast">
                                        <!-- Edit -->
                                        <div x-data="{ open: false }">
                                            <button @click="open = true"
                                                class="p-space-2 text-neutral-500 hover:text-info bg-transparent hover:bg-neutral-100 rounded-element transition-all"
                                                title="Edit">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                    </path>
                                                </svg>
                                            </button>

                                            <div x-show="open" x-cloak class="relative z-50">
                                                <div x-show="open" x-transition.opacity
                                                    class="fixed inset-0 bg-canvas/80 backdrop-blur-sm"></div>
                                                <div class="fixed inset-0 z-10 overflow-y-auto">
                                                    <div class="flex min-h-full items-center justify-center p-space-4">
                                                        <div @click.away="open = false"
                                                            class="relative transform overflow-hidden rounded-surface bg-surface border border-neutral-200 shadow-4 transition-all sm:w-full sm:max-w-md p-space-6">
                                                            <h3 class="font-display text-lg text-primary font-bold mb-space-4">
                                                                Modify Protocol</h3>
                                                            <form action="{{ route('tasks.update', $task) }}" method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="mb-space-6">
                                                                    <input type="text" name="name" value="{{ $task->name }}"
                                                                        class="w-full bg-element text-primary border border-neutral-200 rounded-element px-space-4 py-space-3 font-body focus:outline-none focus:ring-2 focus:ring-accent"
                                                                        required>
                                                                </div>
                                                                <div class="flex justify-end gap-space-3">
                                                                    <button type="button" @click="open = false"
                                                                        class="px-space-4 py-space-2 text-sm text-secondary hover:text-primary transition-colors">CANCEL</button>
                                                                    <button type="submit"
                                                                        class="bg-accent text-accent-contrast px-space-4 py-space-2 rounded-element font-bold text-sm shadow-2 hover:shadow-hover">UPDATE</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Delete -->
                                        <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                            onsubmit="return confirm('Terminate this protocol permanently?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-space-2 text-neutral-500 hover:text-error bg-transparent hover:bg-neutral-100 rounded-element transition-all"
                                                title="Terminate">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @else
                <div class="bg-surface rounded-surface border border-neutral-200 shadow-2 p-space-12 text-center">
                    <div
                        class="mx-auto h-24 w-24 bg-element rounded-full flex items-center justify-center mb-space-6 shadow-inset animate-pulse">
                        <svg class="h-12 w-12 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <h2 class="font-display text-2xl font-bold text-primary mb-space-2">Awaiting Project Selection</h2>
                    <p class="text-secondary font-body max-w-md mx-auto">Select a project sector from the sidebar to engage
                        task protocols, or initialize a new project to begin.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>