<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'EduTrack - Gestion Scolaire')</title>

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
        
        /* Role-specific color schemes */
        .role-admin { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .role-directeur { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .role-secretaire { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .role-professeur { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
        .role-eleve { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .role-parent { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
        
        /* Role-specific navigation colors */
        .nav-admin { background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); }
        .nav-directeur { background: rgba(240, 147, 251, 0.1); border: 1px solid rgba(240, 147, 251, 0.3); }
        .nav-secretaire { background: rgba(79, 204, 254, 0.1); border: 1px solid rgba(79, 204, 254, 0.3); }
        .nav-professeur { background: rgba(67, 233, 123, 0.1); border: 1px solid rgba(67, 233, 123, 0.3); }
        .nav-eleve { background: rgba(250, 112, 154, 0.1); border: 1px solid rgba(250, 112, 154, 0.3); }
        .nav-parent { background: rgba(168, 237, 234, 0.1); border: 1px solid rgba(168, 237, 234, 0.3); }
    </style>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        jakarta: ['Jakarta Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('styles')
</head>
<body class="antialiased bg-gray-50 text-gray-900">
    <div class="min-h-screen" x-data="{ sidebarOpen: false }">
        <!-- Role-specific Navigation -->
        @include('layouts.partials.role-navigation')

        <!-- Main Content -->
        <div class="lg:pl-72">
            <!-- Top Navigation -->
            @include('layouts.partials.role-header')

            <!-- Page Content -->
            <main class="pt-20">
                <div class="px-6 py-8">
                    <!-- Page Header -->
                    <div class="mb-8" x-data="{ show: false }" x-show="show" x-init="setTimeout(() => show = true, 100)">
                        @hasSection('page-title')
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                                <div>
                                    <h1 class="text-3xl font-bold text-gray-900 tracking-tight">@yield('page-title')</h1>
                                    @hasSection('page-description')
                                        <p class="mt-1 text-gray-600">@yield('page-description')</p>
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
                        <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-100 shadow-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                    <i class="ph ph-check text-green-600 text-lg"></i>
                                </div>
                                <p class="text-sm text-green-700">{{ session('success') }}</p>
                                <button @click="show = false" class="ml-auto text-green-400 hover:text-green-600">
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

    @stack('scripts')
</body>
</html>