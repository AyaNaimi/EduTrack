<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') - EduTrack</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        
        /* Modern Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0f172a;
        }
        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
        
        /* Glass morphism utilities */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
        
        .glass-dark {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }

        :root {
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --bg-tertiary: #f1f5f9;
            --bg-hover: #f1f5f9;
            
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-tertiary: #64748b;
            --text-muted: #94a3b8;
            
            --border-primary: #e2e8f0;
            --border-secondary: #f1f5f9;
            
            --accent: #0ea5e9;
            --accent-light: #38bdf8;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        [data-theme="dark"] {
            --bg-primary: #0f172a;
            --bg-secondary: #1e293b;
            --bg-tertiary: rgba(255, 255, 255, 0.05);
            --bg-hover: rgba(255, 255, 255, 0.05);
            
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-tertiary: #94a3b8;
            --text-muted: #64748b;
            
            --border-primary: rgba(255, 255, 255, 0.1);
            --border-secondary: rgba(255, 255, 255, 0.05);
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-primary);
        }

        [data-theme="dark"] .glass-panel {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .hover-lift:hover {
            transform: translateY(-2px);
        }
    </style>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        accent: {
                            50: '#fdf4ff',
                            100: '#fae8ff',
                            200: '#f5d0fe',
                            300: '#f0abfc',
                            400: '#e879f9',
                            500: '#d946ef',
                            600: '#c026d3',
                            700: '#a21caf',
                            800: '#86198f',
                            900: '#701a75',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        jakarta: ['Jakarta Sans', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'slide-down': 'slideDown 0.3s ease-out',
                        'scale-in': 'scaleIn 0.2s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        slideDown: {
                            '0%': { transform: 'translateY(-10px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        scaleIn: {
                            '0%': { transform: 'scale(0.95)', opacity: '0' },
                            '100%': { transform: 'scale(1)', opacity: '1' },
                        },
                    },
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('styles')
</head>
<body class="antialiased bg-[#0f172a] text-slate-200" data-theme="dark">
    <div class="min-h-screen" x-data="{ sidebarOpen: false }">
        <!-- Sidebar -->
        @include('layouts.partials.sidebar')

        <!-- Main Content -->
        <div class="lg:pl-72">
            <!-- Top Navigation -->
            @include('layouts.partials.header')

            <!-- Page Content -->
            <main class="pt-20">
                <div class="px-6 py-8">
                    <!-- Page Header -->
                    <div class="mb-8" x-data="{ show: false }" x-show="show" x-init="setTimeout(() => show = true, 100)">
                        @hasSection('page-title')
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                                <div>
                                    <h1 class="text-3xl font-bold text-slate-900 tracking-tight">@yield('page-title')</h1>
                                    @hasSection('page-description')
                                        <p class="mt-1 text-slate-500">@yield('page-description')</p>
                                    @endif
                                </div>
                                @hasSection('actions')
                                    <div class="flex items-center gap-3">
                                        @yield('actions')
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Alerts -->
                    @if (session('success'))
                        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-100 shadow-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center">
                                    <i class="ph ph-check text-emerald-600 text-lg"></i>
                                </div>
                                <p class="text-sm text-emerald-700">{{ session('success') }}</p>
                                <button @click="show = false" class="ml-auto text-emerald-400 hover:text-emerald-600">
                                    <i class="ph ph-x"></i>
                                </button>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-100 shadow-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                                    <i class="ph ph-warning text-red-600 text-lg"></i>
                                </div>
                                <p class="text-sm text-red-700">{{ session('error') }}</p>
                                <button @click="show = false" class="ml-auto text-red-400 hover:text-red-600">
                                    <i class="ph ph-x"></i>
                                </button>
                            </div>
                        </div>
                    @endif

                    <!-- Main Content -->
                    <div x-data="{ show: false }" x-show="show" x-init="setTimeout(() => show = true, 150)">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        // Theme toggle function
        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);

            applyTheme(newTheme);
        }

        // Apply theme to all elements
        function applyTheme(theme) {
            const html = document.documentElement;
            const body = document.body;

            if (theme === 'light') {
                // Light theme classes
                html.classList.remove('dark');
                html.classList.add('light');

                // Body and main containers
                body.classList.remove('bg-[#0f172a]', 'text-slate-200');
                body.classList.add('bg-gray-50', 'text-gray-900');

                // Header
                const header = document.querySelector('header');
                if (header) {
                    header.classList.remove('bg-[#0f172a]/80', 'border-white/5');
                    header.classList.add('bg-white', 'border-gray-200');
                }

                // Sidebar
                const sidebar = document.querySelector('aside');
                if (sidebar) {
                    sidebar.classList.remove('bg-[#0f172a]/80', 'border-white/5');
                    sidebar.classList.add('bg-white', 'border-gray-200');
                }

                // Cards and components
                document.querySelectorAll('.card, .bg-white/5, .bg-gray-50').forEach(el => {
                    el.classList.remove('bg-white/5', 'bg-[#0f172a]/80');
                    el.classList.add('bg-white');
                });

                // Text colors
                document.querySelectorAll('.text-slate-200, .text-slate-400, .text-slate-500').forEach(el => {
                    el.classList.remove('text-slate-200', 'text-slate-400', 'text-slate-500');
                    el.classList.add('text-gray-900', 'text-gray-600', 'text-gray-500');
                });

                // Borders
                document.querySelectorAll('.border-white/5, .border-white/10').forEach(el => {
                    el.classList.remove('border-white/5', 'border-white/10');
                    el.classList.add('border-gray-200', 'border-gray-100');
                });

            } else {
                // Dark theme classes
                html.classList.remove('light');
                html.classList.add('dark');

                // Body and main containers
                body.classList.remove('bg-gray-50', 'text-gray-900');
                body.classList.add('bg-[#0f172a]', 'text-slate-200');

                // Header
                const header = document.querySelector('header');
                if (header) {
                    header.classList.remove('bg-white', 'border-gray-200');
                    header.classList.add('bg-[#0f172a]/80', 'border-white/5');
                }

                // Sidebar
                const sidebar = document.querySelector('aside');
                if (sidebar) {
                    sidebar.classList.remove('bg-white', 'border-gray-200');
                    sidebar.classList.add('bg-[#0f172a]/80', 'border-white/5');
                }

                // Cards and components
                document.querySelectorAll('.card, .bg-white').forEach(el => {
                    el.classList.remove('bg-white');
                    el.classList.add('bg-white/5');
                });

                // Text colors
                document.querySelectorAll('.text-gray-900, .text-gray-600, .text-gray-500').forEach(el => {
                    el.classList.remove('text-gray-900', 'text-gray-600', 'text-gray-500');
                    el.classList.add('text-slate-200', 'text-slate-400', 'text-slate-500');
                });

                // Borders
                document.querySelectorAll('.border-gray-200, .border-gray-100').forEach(el => {
                    el.classList.remove('border-gray-200', 'border-gray-100');
                    el.classList.add('border-white/5', 'border-white/10');
                });
            }
        }

        // Set theme on load
        document.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
            applyTheme(savedTheme);
        });
    </script>
    @stack('scripts')
</body>
</html>
