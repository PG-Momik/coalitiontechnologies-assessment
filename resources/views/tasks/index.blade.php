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
                        selected: '{{ $selectedProject ? $selectedProject->name : 'SELECT PROJECT' }}' 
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
                            SELECT PROJECT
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
        <div class="lg:col-span-3" x-data="{ open: false }">
            @if($selectedProject)
                <div class="flex items-center justify-between mb-space-8">
                    <div>
                        <h2 class="font-display text-3xl font-bold text-primary tracking-tight">{{ $selectedProject->name }}
                        </h2>
                        <p class="text-secondary font-body mt-space-1">Active Task Management Protocols</p>
                    </div>

                    <div class="">
                        <button @click="open = true"
                            class="bg-accent text-accent-contrast px-space-6 py-space-3 rounded-element font-body font-bold shadow-2 hover:shadow-hover hover:-translate-y-0.5 transition-all duration-fast flex items-center gap-space-2 cursor-pointer">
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
                                            <input type="hidden" name="project_id" value="{{ $selectedProject->id }}">
                                            <div class="mb-space-6">
                                                <label
                                                    class="block text-secondary text-xs uppercase tracking-wider mb-space-2">Task
                                                    Parameters</label>
                                                <textarea name="name" rows="3"
                                                    class="w-full bg-element text-primary border border-neutral-200 rounded-element px-space-4 py-space-3 font-body focus:outline-none focus:ring-2 focus:ring-accent transition-all duration-fast"
                                                    placeholder="Define task objective..." required></textarea>
                                            </div>

                                            <div class="mb-space-6" x-data="{ priority: 3 }">
                                                <label
                                                    class="block text-secondary text-xs uppercase tracking-wider mb-space-2">Priority
                                                    Level</label>
                                                <div class="grid grid-cols-5 gap-space-2">
                                                    @foreach([1, 2, 3, 4, 5] as $p)
                                                        <label class="cursor-pointer group">
                                                            <input type="radio" name="priority" value="{{ $p }}"
                                                                x-model="priority" class="peer sr-only">
                                                            @php
                                                                $btnClass = match ($p) {
                                                                    1 => 'bg-red-950 text-white/70 border-red-950 group-hover:bg-red-900 peer-checked:bg-red-900 peer-checked:text-white peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-red-900',
                                                                    2 => 'bg-red-900 text-white/70 border-red-900 group-hover:bg-red-800 peer-checked:bg-red-800 peer-checked:text-white peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-red-800',
                                                                    3 => 'bg-red-700 text-white/70 border-red-700 group-hover:bg-red-600 peer-checked:bg-red-600 peer-checked:text-white peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-red-600',
                                                                    4 => 'bg-red-400 text-red-950/70 border-red-400 group-hover:bg-red-300 peer-checked:bg-red-300 peer-checked:text-red-950 peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-red-300',
                                                                    5 => 'bg-red-200 text-red-900/70 border-red-200 group-hover:bg-red-100 peer-checked:bg-red-100 peer-checked:text-red-900 peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-red-100',
                                                                };
                                                            @endphp
                                                            <div
                                                                class="h-8 flex items-center justify-center rounded border text-xs font-bold transition-all {{ $btnClass }}">
                                                                {{ $p }}
                                                            </div>
                                                        </label>
                                                    @endforeach
                                                </div>
                                                <div
                                                    class="flex justify-between px-1 mt-space-2 text-[10px] uppercase tracking-wider font-bold text-secondary font-mono">
                                                    <span>High</span>
                                                    <span>Low</span>
                                                </div>
                                            </div>
                                            <div class="flex justify-end gap-space-3">
                                                <button type="button" @click="open = false"
                                                    class="bg-transparent text-secondary hover:text-primary px-space-4 py-space-2 rounded-element font-body text-sm transition-colors duration-fast cursor-pointer">CANCEL</button>
                                                <button type="submit"
                                                    class="bg-accent text-accent-contrast px-space-6 py-space-2 rounded-element font-body font-bold text-sm shadow-2 hover:shadow-hover hover:-translate-y-0.5 transition-all duration-fast cursor-pointer">CONFIRM</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-surface/50 rounded-surface border border-neutral-200 shadow-1 overflow-visible p-space-1">
                    @if($tasks->isEmpty())
                        <div
                            class="flex flex-col items-center justify-center min-h-[400px] border-2 border-dashed border-neutral-300 rounded-surface p-space-8 text-center group hover:border-accent/30 transition-colors">
                            <div
                                class="w-16 h-16 bg-neutral-100 rounded-full flex items-center justify-center mb-space-4 group-hover:bg-accent/10 transition-colors">
                                <svg class="w-8 h-8 text-neutral-400 group-hover:text-accent transition-colors" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="font-display text-lg font-bold text-primary mb-space-2">Project Initialized</h3>
                            <p class="text-secondary font-body max-w-sm mx-auto mb-space-6">This project is ready for action.
                                Initialize your first task to get started.</p>
                            <button @click="open = true"
                                class="bg-surface border border-neutral-300 text-primary px-space-6 py-space-2 rounded-element font-body font-bold text-sm hover:border-accent hover:text-accent transition-colors cursor-pointer shadow-sm hover:shadow-md">
                                INITIALIZE TASK
                            </button>
                        </div>
                    @else
                        <div id="task-list" class="flex flex-col gap-space-1">
                            @foreach($tasks as $task)
                                <div
                                    class="bg-surface rounded-element border border-transparent hover:border-neutral-200 shadow-sm transition-all duration-fast">
                                    @include('partials.task-item', ['task' => $task, 'level' => 0])
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <!-- Dashboard Grid -->
                @if($projects->isEmpty())
                    {{-- Empty State: No Projects --}}
                    <div
                        class="h-full flex flex-col items-center justify-center min-h-[400px] border-2 border-dashed border-neutral-300 rounded-surface p-space-8 text-center">
                        <div class="max-w-md mx-auto" x-data="{ open: false }">
                            <div
                                class="w-20 h-20 bg-neutral-100 rounded-full flex items-center justify-center mx-auto mb-space-6">
                                <svg class="w-10 h-10 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                    </path>
                                </svg>
                            </div>
                            <h2 class="font-display text-2xl font-bold text-primary mb-space-2">Welcome to <br>
                                Time Management
                            </h2>
                            <p class="text-secondary font-body mb-space-8">To begin managing your tasks, you need to initialize
                                a project protocol.</p>

                            <button @click="open = true"
                                class="bg-accent text-accent-contrast px-space-8 py-space-3 rounded-element font-body font-bold shadow-2 hover:shadow-hover hover:-translate-y-0.5 transition-all duration-fast cursor-pointer">
                                INITIALIZE FIRST PROJECT
                            </button>

                            {{-- Duplicate Project Modal for this context --}}
                            <div x-show="open" x-cloak class="relative z-50 text-left">
                                <div x-show="open" x-transition.opacity class="fixed inset-0 bg-canvas/80 backdrop-blur-sm">
                                </div>
                                <div class="fixed inset-0 z-10 overflow-y-auto">
                                    <div class="flex min-h-full items-center justify-center p-space-4">
                                        <div x-show="open" x-transition.scale @click.away="open = false"
                                            class="relative transform overflow-hidden rounded-surface bg-surface border border-neutral-200 shadow-4 transition-all w-full max-w-md p-space-6">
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
                                                        class="bg-transparent text-secondary hover:text-primary px-space-4 py-space-2 rounded-element font-body text-sm transition-colors duration-fast cursor-pointer">ABORT</button>
                                                    <button type="submit"
                                                        class="bg-accent text-accent-contrast px-space-6 py-space-2 rounded-element font-body font-bold text-sm shadow-2 hover:shadow-hover hover:-translate-y-0.5 transition-all duration-fast cursor-pointer">EXECUTE</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="space-y-space-8">
                        <div>
                            <h2 class="font-display text-3xl font-bold text-primary tracking-tight">SYSTEM DASHBOARD</h2>
                            <p class="text-secondary font-body mt-space-1">Global Project Overview</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-space-6">
                            @foreach($projects as $project)
                                @php
                                    $total = $project->tasks_count;
                                    $completed = $project->completed_tasks_count;
                                    $percentage = $total > 0 ? round(($completed / $total) * 100) : 0;
                                @endphp
                                <a href="{{ route('tasks.index', ['project_id' => $project->id]) }}"
                                    class="group block bg-surface rounded-surface border border-neutral-200 p-space-6 shadow-2 hover:shadow-3 hover:-translate-y-1 transition-all duration-normal cursor-pointer relative overflow-hidden">
                                    <div class="flex items-start justify-between mb-space-4">
                                        <div>
                                            <h3
                                                class="font-display text-xl font-bold text-primary group-hover:text-accent transition-colors">
                                                {{ $project->name }}
                                            </h3>
                                            <p class="text-secondary text-xs mt-1 font-mono uppercase tracking-widest">Active
                                                Protocol</p>
                                        </div>
                                        <!-- Circular Badge -->
                                        <div
                                            class="flex items-center justify-center w-12 h-12 rounded-full border-2 border-neutral-100 bg-element shadow-sm group-hover:border-accent/30 transition-colors">
                                            <div class="text-center">
                                                <span
                                                    class="block text-xs font-bold text-primary leading-none">{{ $completed }}</span>
                                                <span
                                                    class="block text-[10px] text-secondary leading-none border-t border-neutral-300 mt-0.5 pt-0.5">{{ $total }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="w-full bg-neutral-100 rounded-full h-2 mb-space-2 overflow-hidden">
                                        <div class="bg-accent h-2 rounded-full transition-all duration-1000 ease-out"
                                            style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <div class="flex justify-between items-center text-xs text-secondary">
                                        <span>Progress</span>
                                        <span class="font-bold">{{ $percentage }}%</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </div>

    </div>
</x-app-layout>