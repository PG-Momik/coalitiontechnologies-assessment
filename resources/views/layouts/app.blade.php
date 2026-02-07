<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-canvas">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Task Manager') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Syncopate:wght@400;700&display=swap"
        rel="stylesheet">

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>
</head>

<body class="h-full antialiased font-body text-primary bg-canvas">
    <div class="min-h-full flex flex-col">
        <!-- Navigation -->
        <nav class="bg-surface border-b border-neutral-200 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-space-4 sm:px-space-6 lg:px-space-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="shrink-0 flex items-center">
                            <a href="{{ route('tasks.index') }}" class="flex items-center gap-space-3">
                                <div
                                    class="w-10 h-10 bg-accent rounded-element flex items-center justify-center text-accent-contrast font-display font-bold text-xl shadow-2">
                                    T</div>
                                <span class="text-xl font-display font-bold text-primary tracking-wider">TASK
                                    MANAGEMENT</span>
                            </a>
                        </div>
                    </div>
                    <div class="flex items-center gap-space-4">
                        <!-- User Avatar -->
                        <img src="https://ui-avatars.com/api/?name=Admin+User&background=eb474c&color=fff"
                            alt="User Avatar"
                            class="h-10 w-10 rounded-full border border-neutral-200 shadow-1 cursor-pointer hover:shadow-2 transition-shadow">
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="flex-1">
            <div class="max-w-7xl mx-auto py-space-8 px-space-4 sm:px-space-6 lg:px-space-8">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                        class="mb-space-6 bg-success/10 border border-success text-success px-space-4 py-space-3 rounded-element flex items-center shadow-2 backdrop-blur-sm"
                        role="alert">
                        <svg class="w-5 h-5 mr-space-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span class="text-sm font-medium">SUCCESS: {{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-space-6 bg-error/10 border border-error text-error px-space-4 py-space-3 rounded-element shadow-2 backdrop-blur-sm"
                        role="alert">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>
    </div>
</body>

</html>