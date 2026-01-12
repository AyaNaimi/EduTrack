<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduTrack - L'Excellence Éducative Haute Couture</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100;300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@200;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --accent: #3b82f6;
            --accent-glow: rgba(59, 130, 246, 0.5);
            --bg-deep: #01040a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-deep);
            color: #f1f5f9;
            overflow-x: hidden;
            width: 100%;
        }

        .font-jakarta {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Grain Overlay */
        .grain-overlay {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
            opacity: 0.035;
            pointer-events: none;
            z-index: 9998;
        }

        /* Spotlight Effect */
        .spotlight {
            position: fixed;
            width: 100vw;
            height: 100vh;
            max-width: 800px;
            max-height: 800px;
            background: radial-gradient(circle, var(--accent-glow) 0%, transparent 60%);
            pointer-events: none;
            z-index: -1;
            transform: translate(-50%, -50%);
            mix-blend-mode: screen;
            filter: blur(60px);
            opacity: 0.6;
            transition: opacity 0.5s ease;
        }

        /* Animated Gradient Text */
        .gradient-text {
            background: linear-gradient(
                to right,
                #94a3b8 20%,
rgb(196, 198, 199) 40%,
                #f8fafc 60%,
                
                #94a3b8 80%
            );            background-size: 300% 300%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientFlow 8s ease infinite;
        }

        @keyframes gradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Shimmer Text */
        .shimmer-luxury {
            background: linear-gradient(
                to right,
                #94a3b8 10%,
                #f8fafc 30%,
                #f8fafc 50%,
                #f8fafc 70%,
                #94a3b8 90%
            );
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmerText 6s linear infinite;
        }

        @keyframes shimmerText {
            to { background-position: 200% center; }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #01040a;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #1e3a8a, #3b82f6);
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, #3b82f6, #06b6d4);
        }

        /* Glass Panel */
        .glass-panel {
            background: linear-gradient(135deg, rgba(10, 15, 30, 0.7) 0%, rgba(10, 15, 30, 0.4) 100%);
            backdrop-filter: blur(30px) saturate(180%);
            -webkit-backdrop-filter: blur(30px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 
                0 8px 32px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.05);
        }

        /* Mesh Grid */
        .mesh-grid {
            mask-image: radial-gradient(ellipse at center, black 20%, transparent 70%);
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.015) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.015) 1px, transparent 1px);
            background-size: 60px 60px;
        }

        /* Glow Effects */
        .glow-blue {
            box-shadow: 0 0 40px rgba(59, 130, 246, 0.3), 0 0 80px rgba(59, 130, 246, 0.1);
        }

        .glow-purple {
            box-shadow: 0 0 40px rgba(139, 92, 246, 0.3), 0 0 80px rgba(139, 92, 246, 0.1);
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-15px) rotate(1deg); }
            50% { transform: translateY(-5px) rotate(-0.5deg); }
            75% { transform: translateY(-20px) rotate(0.5deg); }
        }
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float-delayed {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-25px) rotate(2deg); }
        }
        .animate-float-delayed {
            animation: float-delayed 8s ease-in-out infinite;
            animation-delay: 2s;
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.4); }
            50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.8), 0 0 60px rgba(59, 130, 246, 0.4); }
        }
        .animate-pulse-glow {
            animation: pulse-glow 3s ease-in-out infinite;
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            animation: marquee 50s linear infinite;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        .animate-scaleIn {
            animation: scaleIn 0.6s ease-out forwards;
        }

        /* Perspective Card */
        .perspective-card {
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        .card-3d {
            transition: transform 0.5s ease, box-shadow 0.5s ease;
        }

        .card-3d:hover {
            transform: translateY(-10px) rotateX(5deg);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.4);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(59, 130, 246, 0.6);
        }

        .btn-secondary {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(59, 130, 246, 0.5);
        }

        /* Feature Card Hover Effect */
        .feature-card {
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .feature-card:hover::before {
            left: 100%;
        }

        .feature-card::after {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            padding: 1px;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.3), transparent, rgba(139, 92, 246, 0.3));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .feature-card:hover::after {
            opacity: 1;
        }

        /* Stats Card */
        .stats-card {
            position: relative;
        }

        .stats-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #3b82f6, transparent);
            transition: width 0.5s ease;
        }

        .stats-card:hover::after {
            width: 80%;
        }

        /* Responsive Title */
        .responsive-title {
            font-size: clamp(2rem, 7vw + 1rem, 6.5rem);
            line-height: 0.9;
        }

        /* Orb Effect */
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.4;
            pointer-events: none;
        }

        .orb-1 {
            width: 400px;
            height: 400px;
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            animation: float-orb 15s ease-in-out infinite;
        }

        .orb-2 {
            width: 300px;
            height: 300px;
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
            animation: float-orb 20s ease-in-out infinite reverse;
        }

        .orb-3 {
            width: 350px;
            height: 350px;
            background: linear-gradient(135deg, #10b981, #3b82f6);
            animation: float-orb 18s ease-in-out infinite;
        }

        @keyframes float-orb {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }

        /* CTA Glow */
        .cta-glow {
            background: radial-gradient(ellipse at center, rgba(59, 130, 246, 0.15) 0%, transparent 70%);
        }
    </style>
</head>
<body class="bg-[#01040a] text-slate-100 selection:bg-blue-600/40 selection:text-white">
    <div class="grain-overlay"></div>
    <div id="spotlight" class="spotlight hidden lg:block"></div>

    <!-- Floating Orbs -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
        <div class="orb orb-1 top-0 left-0"></div>
        <div class="orb orb-2 top-1/3 right-0"></div>
        <div class="orb orb-3 bottom-0 left-1/3"></div>
    </div>

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 px-4 md:px-8 lg:px-12 py-6" id="navbar">
        <div class="max-w-7xl mx-auto">
            <div class="glass-panel px-6 py-4 rounded-2xl flex items-center justify-between transition-all duration-500" id="nav-container">
                <div class="flex items-center gap-3 group cursor-pointer">
                    <div class="relative">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-5 h-5 text-[#01040a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div class="absolute -inset-2 bg-blue-500/20 blur-xl rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <span class="text-xl md:text-2xl font-black tracking-tighter font-jakarta uppercase">
                        EduTrack<span class="text-blue-500">.</span>
                    </span>
                </div>

                <div class="hidden lg:flex items-center gap-10">
                    <a href="#ecosysteme" class="text-[10px] font-bold uppercase tracking-[0.35em] text-slate-400 hover:text-blue-400 transition-all relative group">
                        Écosystème
                        <span class="absolute -bottom-2 left-0 w-0 h-0.5 bg-blue-500 transition-all group-hover:w-full"></span>
                    </a>
                    <a href="#expertise" class="text-[10px] font-bold uppercase tracking-[0.35em] text-slate-400 hover:text-blue-400 transition-all relative group">
                        Expertise
                        <span class="absolute -bottom-2 left-0 w-0 h-0.5 bg-blue-500 transition-all group-hover:w-full"></span>
                    </a>
                    <a href="#gouvernance" class="text-[10px] font-bold uppercase tracking-[0.35em] text-slate-400 hover:text-blue-400 transition-all relative group">
                        Gouvernance
                        <span class="absolute -bottom-2 left-0 w-0 h-0.5 bg-blue-500 transition-all group-hover:w-full"></span>
                    </a>
                    <a href="#contact" class="text-[10px] font-bold uppercase tracking-[0.35em] text-slate-400 hover:text-blue-400 transition-all relative group">
                        Contact
                        <span class="absolute -bottom-2 left-0 w-0 h-0.5 bg-blue-500 transition-all group-hover:w-full"></span>
                    </a>
                </div>

                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="hidden sm:flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.25em] text-slate-400 hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                            Dashboard
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn-primary px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-[0.25em] text-white">
                            Console
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.25em] text-slate-400 hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                            </svg>
                            Connexion
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-primary px-6 py-3 rounded-xl text-[10px] font-black uppercase tracking-[0.25em] text-white">
                                Démarrer
                            </a>
                        @endif
                    @endauth
                    <button class="lg:hidden p-2 text-slate-300 hover:text-white transition-colors" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="lg:hidden hidden mt-4 glass-panel p-6 rounded-2xl space-y-4 animate-fadeInUp">
                <a href="#ecosysteme" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="block text-base font-bold font-jakarta text-slate-200 py-2 border-b border-white/5">Écosystème</a>
                <a href="#expertise" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="block text-base font-bold font-jakarta text-slate-200 py-2 border-b border-white/5">Expertise</a>
                <a href="#gouvernance" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="block text-base font-bold font-jakarta text-slate-200 py-2 border-b border-white/5">Gouvernance</a>
                <a href="#contact" onclick="document.getElementById('mobile-menu').classList.add('hidden')" class="block text-base font-bold font-jakarta text-slate-200 py-2">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-40 md:pt-52 lg:pt-64 pb-24 md:pb-32 px-4 md:px-8 lg:px-12 overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">
                <div class="text-center lg:text-left z-10">
                    <div class="inline-flex items-center gap-3 px-5 py-2.5 bg-white/[0.03] border border-white/10 rounded-full mb-10 animate-fadeInUp">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                        </span>
                        <span class="text-[9px] font-bold uppercase tracking-[0.4em] text-slate-400">Édition Élite 2024</span>
                    </div>
                    
                    <h1 class="responsive-title font-black tracking-tighter mb-8 font-jakarta animate-fadeInUp" style="animation-delay: 0.1s;">
                        Sublimer <br />
                        <span class="gradient-text">L'Institution.</span>
                    </h1>
                    
                    <p class="text-lg md:text-xl lg:text-2xl text-slate-400 mb-10 leading-relaxed max-w-xl mx-auto lg:mx-0 font-light animate-fadeInUp" style="animation-delay: 0.2s;">
                        L'ingénierie logicielle de précision dédiée aux établissements d'élite. 
                        Une Symphonie technologique pour votre excellence académique.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-5 justify-center lg:justify-start animate-fadeInUp" style="animation-delay: 0.3s;">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-primary px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.3em] text-white flex items-center justify-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Accéder à la Console
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.3em] text-white flex items-center justify-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Initier le Projet
                            </a>
                        @endauth
                        
                        <a href="#ecosysteme" class="btn-secondary px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.3em] text-slate-300 flex items-center justify-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Explorer
                        </a>
                    </div>

                    <!-- Stats Row -->
                    <div class="flex flex-wrap justify-center lg:justify-start gap-8 mt-12 animate-fadeInUp" style="animation-delay: 0.4s;">
                        @php
                            $stats = [
                                ['value' => '500+', 'label' => 'Institutions'],
                                ['value' => '50K+', 'label' => 'Élèves'],
                                ['value' => '99.9%', 'label' => 'Disponibilité']
                            ];
                        @endphp
                        @foreach ($stats as $stat)
                            <div class="text-center lg:text-left">
                                <div class="text-3xl md:text-4xl font-black tracking-tighter gradient-text">{{ $stat['value'] }}</div>
                                <div class="text-[9px] font-bold uppercase tracking-[0.3em] text-slate-500 mt-1">{{ $stat['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Dashboard Preview -->
                <div class="relative animate-float-delayed" style="animation-delay: 0.5s;">
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/20 to-purple-500/20 blur-3xl rounded-full"></div>
                    <div class="glass-panel rounded-3xl lg:rounded-[2.5rem] p-2 shadow-2xl relative z-10">
                        <div class="bg-[#01040a]/60 rounded-[2rem] lg:rounded-[2.3rem] p-6 lg:p-8 border border-white/5">
                            <!-- Dashboard Header -->
                            <div class="flex items-center justify-between mb-8">
                                <div>
                                    <p class="text-[9px] font-bold uppercase tracking-[0.4em] text-blue-400 mb-1">Analytics</p>
                                    <h3 class="text-2xl font-black tracking-tight font-jakarta">Performance</h3>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center border border-white/5">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </div>
                                    <div class="w-10 h-10 rounded-xl bg-blue-500/20 flex items-center justify-center border border-blue-500/20 animate-pulse-glow">
                                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Stats Grid -->
                            <div class="grid grid-cols-2 gap-4 mb-8">
                                <div class="p-5 rounded-2xl bg-gradient-to-br from-blue-500/10 to-cyan-500/10 border border-white/5">
                                    <p class="text-[8px] font-bold uppercase tracking-[0.3em] text-slate-500 mb-2">Taux de réussite</p>
                                    <div class="text-3xl font-black tracking-tighter text-blue-400">98.7%</div>
                                    <div class="mt-3 h-1.5 bg-white/10 rounded-full overflow-hidden">
                                        <div class="h-full w-[98.7%] bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full"></div>
                                    </div>
                                </div>
                                <div class="p-5 rounded-2xl bg-gradient-to-br from-green-500/10 to-emerald-500/10 border border-white/5">
                                    <p class="text-[8px] font-bold uppercase tracking-[0.3em] text-slate-500 mb-2">Présence</p>
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                                        <span class="text-xl font-black tracking-tighter">En direct</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Chart Area -->
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 bg-white/[0.02] rounded-xl border border-white/5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-lg bg-purple-500/10 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                            </svg>
                                        </div>
                                        <span class="text-sm font-bold">Système Opérationnel</span>
                                    </div>
                                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Partners Marquee -->
        <div class="w-full overflow-hidden py-20 border-y border-white/5 mt-24">
            <div class="animate-marquee flex items-center gap-16">
                @php
                    $partners = ['HEC PARIS', 'OXFORD UNIV', 'SORBONNE ACAD', 'STANFORD PREP', 'MIT INNOVATION', 'LOUIS LE GRAND', 'HARVARD EXT', 'CAMBRIDGE', 'POLYTECH', 'ÉCOLE NORMALE'];
                @endphp
                @for ($i = 0; $i < 2; $i++)
                    @foreach ($partners as $partner)
                        <div class="flex items-center gap-3 text-slate-600 font-black tracking-[0.3em] uppercase text-[10px] opacity-50 hover:opacity-100 transition-all cursor-default whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"></path>
                            </svg>
                            {{ $partner }}
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="ecosysteme" class="py-24 md:py-32 px-4 md:px-8 lg:px-12 relative">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-20">
                <div class="inline-block px-5 py-2 bg-blue-500/5 border border-blue-500/20 rounded-full mb-8">
                    <span class="text-[10px] font-bold uppercase tracking-[0.4em] text-blue-400">Intelligence Artificielle</span>
                </div>
                <h2 class="text-4xl md:text-5xl lg:text-6xl font-black tracking-tighter font-jakarta mb-6">
                    L'Excellence <span class="gradient-text">Redéfinie</span>
                </h2>
                <p class="text-slate-500 text-lg max-w-2xl mx-auto font-light">
                    Chaque module est une œuvre d'art technologique, sculpté pour l'excellence absolue.
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $features = [
                        ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Nexus Vision', 'desc' => 'Monitoring holistique avec analyse prédictive des parcours académiques.', 'color' => 'blue', 'delay' => 0],
                        ['icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'title' => 'Algorithme S', 'desc' => 'Planification temporelle orchestrant des milliers de variables complexes.', 'color' => 'purple', 'delay' => 100],
                        ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'title' => 'Quantum Insights', 'desc' => 'Données transformées en décisions stratégiques via graphiques interactifs.', 'color' => 'cyan', 'delay' => 200],
                        ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Vault 256', 'desc' => 'Souveraineté des données avec cryptage de niveau militaire.', 'color' => 'green', 'delay' => 300],
                        ['icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'title' => 'Private Link', 'desc' => 'Messagerie cryptée pour communication fluide direction-familles.', 'color' => 'pink', 'delay' => 400],
                        ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Efficience Max', 'desc' => 'Automatisation réduisant les cycles administratifs de 80%.', 'color' => 'orange', 'delay' => 500],
                    ];
                @endphp

                @foreach ($features as $feature)
                    <div class="feature-card glass-panel rounded-[2rem] p-8 card-3d perspective-card animate-fadeInUp" style="animation-delay: {{ $feature['delay'] }}ms;">
                        <div class="relative mb-6">
                            <div class="w-14 h-14 rounded-2xl bg-{{ $feature['color'] }}-500/10 flex items-center justify-center">
                                <svg class="w-7 h-7 text-{{ $feature['color'] }}-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $feature['icon'] }}"></path>
                                </svg>
                            </div>
                            <div class="absolute -top-2 -right-2 w-6 h-6 bg-{{ $feature['color'] }}-500/20 rounded-full blur-xl"></div>
                        </div>
                        <h3 class="text-xl font-black tracking-tight font-jakarta mb-4">{{ $feature['title'] }}</h3>
                        <p class="text-slate-500 text-sm leading-relaxed font-light">{{ $feature['desc'] }}</p>
                        <div class="mt-6 pt-6 border-t border-white/5">
                            <a href="#" class="inline-flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.25em] text-{{ $feature['color'] }}-400 hover:text-{{ $feature['color']}}-300 transition-colors">
                                Découvrir
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-24 px-4 md:px-8 lg:px-12 bg-gradient-to-b from-transparent via-blue-900/10 to-transparent">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $stats = [
                        ['value' => '99.99%', 'label' => 'Disponibilité', 'sub' => 'Sérénité Totale'],
                        ['value' => '48h', 'label' => 'Déploiement', 'sub' => 'Accompagnement VIP'],
                        ['value' => '24/7', 'label' => 'Support', 'sub' => 'Ligne Directe'],
                        ['value' => '100%', 'label' => 'Satisfaction', 'sub' => 'Fidélité Garantie']
                    ];
                @endphp
                @foreach ($stats as $index => $stat)
                    <div class="stats-card glass-panel p-8 rounded-[2rem] text-center hover:scale-105 transition-all duration-500 animate-fadeInUp" style="animation-delay: {{ $index * 100 }}ms;">
                        <div class="text-3xl md:text-4xl font-black tracking-tighter gradient-text mb-2">{{ $stat['value'] }}</div>
                        <div class="text-[10px] font-bold uppercase tracking-[0.3em] text-slate-500 mb-4">{{ $stat['label'] }}</div>
                        <div class="h-0.5 w-12 bg-white/10 mx-auto transition-all duration-500 group-hover:w-20"></div>
                        <p class="text-[9px] font-bold text-slate-600 uppercase tracking-widest mt-4">{{ $stat['sub'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-32 px-4 md:px-8 lg:px-12 relative">
        <div class="max-w-4xl mx-auto">
            <div class="cta-glow absolute inset-0 rounded-[3rem]"></div>
            <div class="glass-panel rounded-[3rem] p-12 md:p-16 lg:p-20 relative overflow-hidden">
                <div class="absolute inset-0 mesh-grid opacity-20"></div>
                <div class="absolute top-0 right-0 w-64 h-64 bg-blue-500/10 blur-3xl rounded-full"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-purple-500/10 blur-3xl rounded-full"></div>
                
                <div class="relative z-10 text-center">
                    <h2 class="text-4xl md:text-5xl lg:text-6xl font-black tracking-tighter font-jakarta mb-6">
                        Façonnez <br /><span class="gradient-text">L'Héritage</span>
                    </h2>
                    <p class="text-slate-400 text-lg md:text-xl mb-10 max-w-2xl mx-auto font-light">
                        Élevez votre institution vers de nouveaux horizons technologiques.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-5 justify-center">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-primary px-10 py-5 rounded-2xl text-[10px] font-black uppercase tracking-[0.3em] text-white flex items-center justify-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Accéder au Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary px-10 py-5 rounded-2xl text-[10px] font-black uppercase tracking-[0.3em] text-white flex items-center justify-center gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Entretien Privé
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn-secondary px-10 py-5 rounded-2xl text-[10px] font-black uppercase tracking-[0.3em] text-slate-300 flex items-center justify-center">
                                    Demander Brochure
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="py-20 px-4 md:px-8 lg:px-12 border-t border-white/5 bg-[#01040a]/80">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-12 mb-16">
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/20">
                            <svg class="w-6 h-6 text-[#01040a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <span class="text-2xl font-black tracking-tighter font-jakarta uppercase">EduTrack<span class="text-blue-500">.</span></span>
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed mb-8 max-w-sm">
                        L'ingénierie logicielle d'excellence au service du savoir. 
                        Établissant les standards mondiaux de l'éducation de demain.
                    </p>
                    <div class="flex gap-4">
                        @for ($i = 0; $i < 4; $i++)
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/5 flex items-center justify-center hover:bg-blue-500/20 hover:border-blue-500/30 transition-all cursor-pointer group">
                                <div class="w-2 h-2 bg-slate-600 group-hover:bg-blue-400 rounded-full transition-colors"></div>
                            </div>
                        @endfor
                    </div>
                </div>

                @php
                    $footerLinks = [
                        'Intelligence' => ['Nexus Analytics', 'Cloud Souverain', 'IA Gouvernance', 'Machine Learning'],
                        'Expertise' => ['Vision', 'Prestige', 'Certifications', 'Innovation'],
                        'Ressources' => ['Documentation', 'API Reference', 'Support VIP', 'Formation']
                    ];
                @endphp

                @foreach ($footerLinks as $title => $links)
                    <div>
                        <h4 class="text-white font-bold mb-6 uppercase tracking-[0.3em] text-[10px]">{{ $title }}</h4>
                        <ul class="space-y-4">
                            @foreach ($links as $link)
                                <li>
                                    <a href="#" class="text-slate-600 text-xs font-medium hover:text-blue-400 transition-colors uppercase tracking-wide">{{ $link }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-6">
                <p class="text-[10px] font-bold text-slate-700 uppercase tracking-[0.3em] text-center">
                    © {{ date('Y') }} EduTrack. Tous droits réservés.
                </p>
                <div class="flex gap-8">
                    <a href="#" class="text-[10px] font-bold text-slate-700 uppercase tracking-[0.3em] hover:text-blue-400 transition-colors">Confidentialité</a>
                    <a href="#" class="text-[10px] font-bold text-slate-700 uppercase tracking-[0.3em] hover:text-blue-400 transition-colors">Conditions</a>
                    <a href="#" class="text-[10px] font-bold text-slate-700 uppercase tracking-[0.3em] hover:text-blue-400 transition-colors">Mentions</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Spotlight mouse tracking
        const spotlight = document.getElementById('spotlight');
        document.addEventListener('mousemove', (e) => {
            if (spotlight) {
                spotlight.style.left = e.clientX + 'px';
                spotlight.style.top = e.clientY + 'px';
            }
        });

        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        const navContainer = document.getElementById('nav-container');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.remove('py-6');
                navbar.classList.add('py-3');
                navContainer.classList.remove('rounded-2xl', 'px-6', 'py-4');
                navContainer.classList.add('rounded-xl', 'px-5', 'py-3');
            } else {
                navbar.classList.remove('py-3');
                navbar.classList.add('py-6');
                navContainer.classList.add('rounded-2xl', 'px-6', 'py-4');
                navContainer.classList.remove('rounded-xl', 'px-5', 'py-3');
            }
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-fadeInUp').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            observer.observe(el);
        });
    </script>
</body>
</html>
