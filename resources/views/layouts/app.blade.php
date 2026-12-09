<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#00d4ff">
    <meta name="description" content="Project Management Tool">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="ProjectPulse">
    <meta name="msapplication-TileColor" content="#1a1f36">
    <meta name="msapplication-TileImage" content="/images/icon-192.svg">
    
    <!-- App Icons -->
    <link rel="icon" type="image/svg+xml" href="/images/icon-192.svg">
    <link rel="apple-touch-icon" href="/images/icon-180.svg">
    <link rel="manifest" href="/manifest.json">
    
    <title>@yield('title', 'Project Management')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --color-primary: #06B6D4;
            --color-primary-dark: #0891B2;
            --color-success: #10B981;
            --color-warning: #F59E0B;
            --color-danger: #EF4444;
            --color-dark: #0F172A;
            --color-dark-light: #1E293B;
            --color-gray-light: #E2E8F0;
        }

        body {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            color: #E2E8F0;
        }

        .gradient-header {
            background: linear-gradient(135deg, #06B6D4 0%, #0891B2 100%);
        }

        .gradient-success {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
        }

        .gradient-warning {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
        }

        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(6, 182, 212, 0.15);
        }

        .card {
            @apply bg-gradient-to-br from-slate-800/50 via-slate-800/40 to-slate-900/50 border border-slate-700/50 rounded-xl shadow-lg backdrop-blur-sm;
        }

        .card-lg {
            @apply card p-8;
        }

        .card-md {
            @apply card p-6;
        }

        .card-sm {
            @apply card p-4;
        }

        .input-field {
            @apply w-full px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 placeholder-slate-400 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition;
        }

        .input-search {
            @apply input-field py-2;
        }

        .select-field {
            @apply w-full px-4 py-3 bg-slate-700/40 border border-slate-600/50 rounded-lg text-slate-100 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500/50 transition;
        }

        .select-filter {
            @apply select-field py-2;
        }

        .priority-high {
            border-left: 4px solid #EF4444;
        }

        .priority-medium {
            border-left: 4px solid #F59E0B;
        }

        .priority-low {
            border-left: 4px solid #10B981;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-backlog {
            background: rgba(100, 116, 139, 0.2);
            color: #CBD5E1;
        }

        .badge-todo {
            background: rgba(59, 130, 246, 0.2);
            color: #93C5FD;
        }

        .badge-in-progress {
            background: rgba(6, 182, 212, 0.2);
            color: #67E8F9;
        }

        .badge-on-hold {
            background: rgba(245, 158, 11, 0.2);
            color: #FCD34D;
        }

        .badge-done {
            background: rgba(16, 185, 129, 0.2);
            color: #6EE7B7;
        }

        .badge-cancelled {
            background: rgba(239, 68, 68, 0.2);
            color: #FCA5A5;
        }

        .metric-card {
            background: rgba(30, 41, 59, 0.5);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(100, 116, 139, 0.2);
        }

        .metric-card:hover {
            background: rgba(30, 41, 59, 0.8);
            border-color: rgba(6, 182, 212, 0.4);
        }

        /* Prose link styling */
        .prose a {
            text-decoration: underline;
            text-decoration-color: rgba(34, 197, 230, 0.5);
            text-decoration-thickness: 1.5px;
            text-underline-offset: 3px;
        }

        .prose a:hover {
            text-decoration-color: rgba(34, 197, 230, 1);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.5s ease-out;
        }

        /* Drag and Drop Styles */
        [draggable="true"] {
            cursor: grab;
        }

        [draggable="true"]:active {
            cursor: grabbing;
        }

        .dragging {
            opacity: 0.5;
            transform: scale(0.95);
        }

        .drop-active {
            border: 2px solid #06B6D4;
            background: rgba(6, 182, 212, 0.1);
            border-radius: 0.5rem;
        }

        @keyframes dragFeedback {
            from {
                opacity: 0.5;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .drag-complete {
            animation: dragFeedback 0.3s ease-out;
        }

        .sidebar-active {
            background: rgba(6, 182, 212, 0.1);
            border-left: 3px solid #06B6D4;
            color: #06B6D4;
        }

        .sidebar-icon {
            display: inline-block;
            margin-right: 12px;
        }

        /* Dark theme scrollbar styling */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(30, 41, 59, 0.5);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(100, 116, 139, 0.6);
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(100, 116, 139, 0.9);
        }

        /* Firefox scrollbar */
        * {
            scrollbar-color: rgba(100, 116, 139, 0.6) rgba(30, 41, 59, 0.5);
            scrollbar-width: thin;
        }

        .main-content {
            transition: margin-left 0.3s ease-in-out;
        }

        .sidebar-hidden .main-content {
            margin-left: 0 !important;
        }
    </style>
</head>
<body>
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 bg-gradient-to-b from-slate-900 to-slate-800 border-r border-slate-700 shadow-2xl transition-all duration-300 fixed left-0 top-0 h-screen z-40 lg:sticky -translate-x-full lg:translate-x-0 flex flex-col">
            <div class="flex items-center justify-between p-6 border-b border-slate-700 sticky top-0 bg-gradient-to-b from-slate-900 to-slate-800">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 96" class="w-9 h-9">
                            <!-- Background -->
                            <rect width="96" height="96" fill="#1a1f36" rx="22"/>
                            
                            <!-- Main circle -->
                            <circle cx="48" cy="48" r="33" fill="#00d4ff" opacity="0.95"/>
                            
                            <!-- Dashboard grid pattern -->
                            <g fill="none" stroke="#1a1f36" stroke-width="2" stroke-linecap="round">
                                <rect x="21" y="21" width="14" height="14"/>
                                <rect x="40" y="21" width="14" height="14"/>
                                <rect x="21" y="40" width="14" height="14"/>
                                <rect x="40" y="40" width="14" height="14"/>
                            </g>
                            
                            <!-- Accent lines -->
                            <line x1="24" y1="62" x2="72" y2="62" stroke="#1a1f36" stroke-width="1" stroke-linecap="round" opacity="0.7"/>
                            <line x1="24" y1="68" x2="72" y2="68" stroke="#1a1f36" stroke-width="1" stroke-linecap="round" opacity="0.5"/>
                        </svg>
                    </div>
                    <h1 class="text-xl font-bold bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">ProjectPulse</h1>
                </div>
            </div>

            <nav class="p-4 space-y-2 flex-1 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg transition duration-200 {{ request()->routeIs('dashboard') ? 'sidebar-active bg-gradient-to-r from-cyan-500/10 to-blue-500/10' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-700/50' }}">
                    <svg class="sidebar-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h2a1 1 0 001-1v-6h4v6a1 1 0 001 1h2a1 1 0 001-1V9m-9 11l-5-5m0 0L9 7m3 5v6m0 0l5-5m0 0L17 7" />
                    </svg>
                    <span class="font-medium">Dashboard</span>
                </a>
                <a href="{{ route('tasks.my-tasks') }}" class="flex items-center px-4 py-3 rounded-lg transition duration-200 {{ request()->routeIs('tasks.my-tasks') ? 'sidebar-active bg-gradient-to-r from-cyan-500/10 to-blue-500/10' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-700/50' }}">
                    <svg class="sidebar-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    <span class="font-medium">My Tasks</span>
                </a>
                <a href="{{ route('projects.index') }}" class="flex items-center px-4 py-3 rounded-lg transition duration-200 {{ (request()->routeIs('projects.index') || request()->routeIs('projects.archived') || request()->routeIs('projects.board')) ? 'sidebar-active bg-gradient-to-r from-cyan-500/10 to-blue-500/10' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-700/50' }}">
                    <svg class="sidebar-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6z" />
                    </svg>
                    <span class="font-medium">Projects</span>
                </a>
            </nav>

            <div class="fixed bottom-0 left-0 w-64 p-4 border-t border-slate-700 bg-gradient-to-t from-slate-900 via-slate-800 to-transparent">
                <div class="flex items-center space-x-3 mb-4 p-3 rounded-lg bg-slate-700/30 hover:bg-slate-700/50 transition">
                    <div class="w-10 h-10 bg-gradient-header rounded-full flex items-center justify-center flex-shrink-0 font-bold text-white">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-slate-100 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-slate-400 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Sign out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div id="main-container" class="flex-1 flex flex-col overflow-hidden w-full lg:ml-0 main-content">
            <!-- Top Bar -->
            <header class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 border-b border-slate-700 px-6 py-4 shadow-lg backdrop-blur">
                <div class="flex items-center justify-between">
                    <h2 class="text-3xl font-bold bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent">@yield('header', 'Dashboard')</h2>
                    <button id="sidebar-toggle" class="p-2 hover:bg-slate-700 rounded lg:hidden">
                        <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-auto">
                <div class="p-6 space-y-6">
                    @if ($errors->any())
                        <div class="animate-fade-in-up rounded-xl p-4 bg-red-500/10 border border-red-500/30 backdrop-filter backdrop-blur">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-semibold text-red-200">Validation error</h3>
                                    <ul class="mt-2 list-disc list-inside text-sm text-red-100">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="animate-fade-in-up rounded-xl p-4 bg-green-500/10 border border-green-500/30 backdrop-filter backdrop-blur">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-semibold text-green-200">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('sidebar-toggle');
        const mainContainer = document.getElementById('main-container');
        const body = document.documentElement;

        // Zorg ervoor dat sidebar ingeklapt is op mobiel
        const updateSidebarState = () => {
            if (window.innerWidth < 1024) { // lg breakpoint
                sidebar.classList.add('-translate-x-full');
                body.classList.add('sidebar-hidden');
                mainContainer.classList.add('sidebar-hidden');
            } else {
                sidebar.classList.remove('-translate-x-full');
                body.classList.remove('sidebar-hidden');
                mainContainer.classList.remove('sidebar-hidden');
            }
        };

        // Initieel instellen
        updateSidebarState();

        // Update bij resize
        window.addEventListener('resize', updateSidebarState);

        toggle?.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('-translate-x-full');
            body.classList.toggle('sidebar-hidden');
            mainContainer.classList.toggle('sidebar-hidden');
        });

        // Voeg overlay toe voor fullscreen effect op mobiel
        document.addEventListener('click', function(e) {
            const isClickInsideSidebar = sidebar?.contains(e.target);
            const isClickOnToggle = toggle?.contains(e.target);
            
            if (!isClickInsideSidebar && !isClickOnToggle && window.innerWidth < 1024) {
                if (!sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.add('-translate-x-full');
                    body.classList.add('sidebar-hidden');
                    mainContainer.classList.add('sidebar-hidden');
                }
            }
        });

        // Prevent sidebar from closing when clicking inside it
        sidebar?.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        // Register Service Worker for PWA functionality
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/service-worker.js')
                .then(registration => {
                    console.log('✓ Service Worker registered successfully');
                })
                .catch(error => {
                    console.warn('✗ Service Worker registration failed:', error);
                });
        }

        // Handle PWA install prompt
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            // You can show an install button here if desired
            console.log('Install prompt available');
        });

        // Auto-reload when connection is restored
        window.addEventListener('online', () => {
            console.log('Connection restored - reloading');
            location.reload();
        });
    </script>

    @stack('scripts')
</body>
</html>
