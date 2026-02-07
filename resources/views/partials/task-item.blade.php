@props(['task', 'level' => 0])

<div class="group relative flex flex-col transition-all duration-fast hover:bg-element border-b border-neutral-200/50 last:border-0"
    style="margin-left: {{ $level * 20 }}px;">

    <div class="flex items-start gap-space-4 p-space-4">
        <!-- Drag Handle -->
        <div
            class="pt-space-1 text-neutral-500 group-hover:text-accent cursor-grab transition-colors opacity-0 group-hover:opacity-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path>
            </svg>
        </div>

        <!-- Completion Checkbox -->
        <form action="{{ route('tasks.toggle-complete', $task) }}" method="POST" class="pt-1">
            @csrf
            <button type="submit"
                class="w-5 h-5 rounded border {{ $task->is_completed ? 'bg-accent border-accent text-accent-contrast' : 'border-neutral-300 bg-surface' }} flex items-center justify-center transition-all cursor-pointer hover:border-accent">
                @if($task->is_completed)
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                    </svg>
                @endif
            </button>
        </form>

        <!-- Content -->
        <div class="flex-1 min-w-0">
            <p
                class="font-body text-sm font-medium {{ $task->is_completed ? 'text-neutral-400 line-through' : 'text-primary' }} leading-relaxed transition-colors">
                {{ $task->name }}
            </p>
            <div class="flex items-center gap-space-3 mt-space-1">
                @if($task->priority)
                    @php
                        $priorityClass = match ($task->priority) {
                            1 => 'bg-red-900 text-white',
                            2 => 'bg-red-700 text-white',
                            3 => 'bg-red-500 text-white',
                            4 => 'bg-red-300 text-red-900',
                            5 => 'bg-red-100 text-red-800',
                            default => 'bg-neutral-100 text-neutral-500'
                        };
                    @endphp
                    <span class="text-[10px] uppercase font-bold px-1.5 py-0.5 rounded {{ $priorityClass }}"
                        title="Priority Level">
                        {{ 'Priority ' . $task->priority }}
                    </span>
                @endif
                <span class="text-[10px] text-secondary font-mono">{{ $task->created_at->diffForHumans() }}</span>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-space-1 opacity-0 group-hover:opacity-100 transition-opacity duration-fast">
            <!-- Add Subtask -->
            <div x-data="{ open: false, priority: 3 }">
                <button @click="open = true"
                    class="p-1.5 text-neutral-400 hover:text-accent hover:bg-neutral-100 rounded-md transition-colors cursor-pointer"
                    title="Add Subtask">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </button>
                <!-- Subtask Modal -->
                <template x-teleport="body">
                    <div x-show="open" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-canvas/80 backdrop-blur-sm"
                            @click="open = false"></div>
                        <div x-show="open" x-transition.scale
                            class="relative bg-surface rounded-surface border border-neutral-200 shadow-4 w-full max-w-md p-6 z-10">
                            <h3 class="font-display text-lg text-primary font-bold mb-4 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-accent"></span>
                                Add Subtask
                            </h3>
                            <form action="{{ route('tasks.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="project_id" value="{{ $task->project_id }}">
                                <input type="hidden" name="parent_id" value="{{ $task->id }}">

                                <div class="mb-4">
                                    <label
                                        class="block text-secondary text-xs uppercase tracking-wider mb-2">Description</label>
                                    <textarea name="name" rows="2"
                                        class="w-full bg-element text-primary border border-neutral-200 rounded-element px-4 py-3 font-body focus:ring-2 focus:ring-accent focus:outline-none placeholder-neutral-500"
                                        placeholder="Subtask details..." required></textarea>
                                </div>

                                <div class="flex justify-end gap-3">
                                    <button type="button" @click="open = false"
                                        class="text-secondary hover:text-primary text-sm px-4 py-2 cursor-pointer transition-colors">CANCEL</button>
                                    <button type="submit"
                                        class="bg-accent text-accent-contrast font-bold text-sm px-4 py-2 rounded shadow hover:shadow-lg hover:brightness-110 transition-all cursor-pointer">ADD
                                        SUBTASK</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Edit -->
            <div x-data="{ open: false, priority: {{ $task->priority ?? 3 }} }">
                <button @click="open = true"
                    class="p-1.5 text-neutral-400 hover:text-info hover:bg-neutral-100 rounded-md transition-colors cursor-pointer"
                    title="Edit">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                        </path>
                    </svg>
                </button>
                <template x-teleport="body">
                    <div x-show="open" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-canvas/80 backdrop-blur-sm"
                            @click="open = false"></div>
                        <div x-show="open" x-transition.scale
                            class="relative bg-surface rounded-surface border border-neutral-200 shadow-4 w-full max-w-md p-6 z-10">
                            <h3 class="font-display text-lg text-primary font-bold mb-4 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-info"></span>
                                Edit Task
                            </h3>
                            <form action="{{ route('tasks.update', $task) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-4">
                                    <label
                                        class="block text-secondary text-xs uppercase tracking-wider mb-2">Description</label>
                                    <input type="text" name="name" value="{{ $task->name }}"
                                        class="w-full bg-element text-primary border border-neutral-200 rounded-element px-4 py-3 font-body focus:ring-2 focus:ring-accent focus:outline-none placeholder-neutral-500"
                                        required>
                                </div>

                                <div class="mb-6">
                                    <label
                                        class="block text-secondary text-xs uppercase tracking-wider mb-2">Priority</label>
                                    <div class="grid grid-cols-5 gap-2">
                                        @foreach([1, 2, 3, 4, 5] as $p)
                                            <label class="cursor-pointer group">
                                                <input type="radio" name="priority" value="{{ $p }}" x-model="priority" class="peer sr-only">
                                                @php
                                                    $btnClass = match($p) {
                                                        1 => 'bg-red-950 text-white/70 border-red-950 group-hover:bg-red-900 peer-checked:bg-red-900 peer-checked:text-white peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-red-900',
                                                        2 => 'bg-red-900 text-white/70 border-red-900 group-hover:bg-red-800 peer-checked:bg-red-800 peer-checked:text-white peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-red-800',
                                                        3 => 'bg-red-700 text-white/70 border-red-700 group-hover:bg-red-600 peer-checked:bg-red-600 peer-checked:text-white peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-red-600',
                                                        4 => 'bg-red-400 text-red-950/70 border-red-400 group-hover:bg-red-300 peer-checked:bg-red-300 peer-checked:text-red-950 peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-red-300',
                                                        5 => 'bg-red-200 text-red-900/70 border-red-200 group-hover:bg-red-100 peer-checked:bg-red-100 peer-checked:text-red-900 peer-checked:ring-2 peer-checked:ring-offset-2 peer-checked:ring-red-100',
                                                    };
                                                @endphp
                                                <div class="h-8 flex items-center justify-center rounded border text-xs font-bold transition-all {{ $btnClass }}">
                                                    {{ $p }}
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                    <div class="flex justify-between px-1 mt-2 text-[10px] uppercase tracking-wider font-bold text-secondary font-mono">
                                        <span>High</span>
                                        <span>Low</span>
                                    </div>
                                </div>

                                <div class="flex justify-end gap-3">
                                    <button type="button" @click="open = false"
                                        class="text-secondary hover:text-primary text-sm px-4 py-2 cursor-pointer transition-colors">CANCEL</button>
                                    <button type="submit"
                                        class="bg-accent text-accent-contrast font-bold text-sm px-4 py-2 rounded shadow hover:shadow-lg hover:brightness-110 transition-all cursor-pointer">UPDATE
                                        TASK</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Delete -->
            <!-- Delete -->
            <div x-data="{ open: false }">
                <button @click="open = true"
                    class="p-1.5 text-neutral-400 hover:text-error hover:bg-neutral-100 rounded-md transition-colors cursor-pointer"
                    title="Delete">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                        </path>
                    </svg>
                </button>
                <template x-teleport="body">
                    <div x-show="open" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                        <div x-show="open" x-transition.opacity class="fixed inset-0 bg-canvas/80 backdrop-blur-sm"
                            @click="open = false"></div>
                        <div x-show="open" x-transition.scale
                            class="relative bg-surface rounded-surface border border-neutral-200 shadow-4 w-full max-w-sm p-6 z-10">
                            <h3 class="font-display text-lg text-primary font-bold mb-2 flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-error"></span>
                                Confirm Deletion
                            </h3>
                            <p class="text-secondary text-sm mb-6">Are you sure you want to delete this task? All
                                subtasks will also be permanently removed.</p>

                            <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <div class="flex justify-end gap-3">
                                    <button type="button" @click="open = false"
                                        class="text-secondary hover:text-primary text-sm px-4 py-2 cursor-pointer transition-colors">CANCEL</button>
                                    <button type="submit"
                                        class="bg-error text-white font-bold text-sm px-4 py-2 rounded shadow hover:shadow-lg hover:brightness-110 transition-all cursor-pointer">DELETE</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Recursive Children -->
    @if($task->children->isNotEmpty())
        <div class="flex flex-col border-l border-neutral-200/50" style="margin-left: {{ 20 }}px;">
            @foreach($task->children as $child)
                @include('partials.task-item', ['task' => $child, 'level' => $level + 1])
            @endforeach
        </div>
    @endif
</div>