<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eduplex - @yield('title', 'Dashboard')</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #F6F7FA; color: #1E1E2D; }
        .sidebar { background-color: #1A1C29; }
        .nav-item.active { background-color: #C4F069; color: #1A1C29; }
        .nav-item.active svg { stroke: #1A1C29; fill: none; }
        .nav-item:not(.active) { color: #8A8B9F; }
        .nav-item:not(.active) svg { stroke: #8A8B9F; fill: none; }
        .nav-item:not(.active):hover { background-color: rgba(255, 255, 255, 0.05); color: #fff; }
        .nav-item:not(.active):hover svg { stroke: #fff; }
        
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: rgba(156, 163, 175, 0.3);
            border-radius: 20px;
        }
    </style>
    @stack('styles')
</head>
<body class="flex h-screen overflow-hidden antialiased">
    <!-- Sidebar -->
    <aside class="sidebar w-64 h-full flex flex-col py-6 px-4 rounded-r-3xl transition-all duration-300 relative z-20">
        <!-- Logo -->
        <div class="flex items-center gap-3 px-4 mb-8">
            <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center">
                <svg class="w-5 h-5 text-[#1A1C29]" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
            </div>
            <span class="text-white text-xl font-semibold tracking-wide">Eduplex</span>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 space-y-2 overflow-y-auto custom-scrollbar pr-2">
            @php
                $navItems = [
                    ['name' => 'Dashboard', 'route' => 'dashboard', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
                    ['name' => 'My Courses', 'route' => 'courses', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                    ['name' => 'My Classes', 'route' => 'classes', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
                ];

                if (auth()->user()->role == 'admin') {
                    $navItems[] = ['name' => 'PPDB', 'route' => 'ppdb.index', 'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z'];
                    $navItems[] = ['name' => 'Keuangan', 'route' => 'finance.index', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'];
                    $navItems[] = ['name' => 'Asrama', 'route' => 'dormitory.index', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'];
                    $navItems[] = ['name' => 'UKS', 'route' => 'uks.index', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01'];
                    $navItems[] = ['name' => 'HRD', 'route' => 'hrd.index', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'];
                }

                if (auth()->user()->role == 'ortu') {
                    $navItems[] = ['name' => 'Monitoring Anak', 'route' => 'parent.dashboard', 'icon' => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z'];
                }

                $navItems = array_merge($navItems, [
                    ['name' => 'Messages', 'route' => 'messages', 'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z'],
                    // ['name' => 'Calendars', 'route' => 'calendars', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    // ['name' => 'Settings', 'route' => 'settings', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z'],
                ]);
            @endphp

            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}" class="nav-item flex items-center justify-between px-4 py-3 rounded-2xl transition-colors duration-200 {{ request()->routeIs($item['route']) ? 'active' : '' }}">
                    <div class="flex items-center gap-4">
                        <svg class="w-5 h-5 stroke-2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                            <path d="{{ $item['icon'] }}" />
                            @if($item['name'] == 'Settings')
                                <circle cx="12" cy="12" r="3" />
                            @endif
                        </svg>
                        <span class="font-medium text-sm">{{ $item['name'] }}</span>
                    </div>
                </a>
            @endforeach
        </nav>

        <!-- Logout Button -->
        <div class="mt-4 px-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-4 px-4 py-3 rounded-2xl text-[#F26E6E] hover:bg-[#F26E6E]/10 transition-colors duration-200">
                    <svg class="w-5 h-5 stroke-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span class="font-medium text-sm">Logout</span>
                </button>
            </form>
        </div>

        <!-- Mobile App Promo -->
        <div class="mt-8 bg-[#C4F069] rounded-2xl p-4 relative overflow-hidden">
            <div class="relative z-10">
                <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center mb-3">
                    <svg class="w-4 h-4 text-[#1A1C29]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                    </svg>
                </div>
                <p class="text-[#1A1C29] text-sm font-semibold pr-8">Download our mobile app</p>
            </div>
            <div class="absolute right-[-10px] top-1/2 transform -translate-y-1/2 flex flex-col gap-1.5 opacity-30">
                <div class="w-12 h-1.5 bg-[#1A1C29] rounded-full"></div>
                <div class="w-10 h-1.5 bg-[#1A1C29] rounded-full"></div>
                <div class="w-8 h-1.5 bg-[#1A1C29] rounded-full"></div>
                <div class="w-12 h-1.5 bg-[#1A1C29] rounded-full"></div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full relative overflow-hidden">
        <!-- Header -->
        <header class="h-20 flex items-center justify-between px-8 bg-transparent z-10">
            <h1 class="text-2xl font-semibold text-[#1E1E2D]">@yield('header_title', 'Welcome back ' . auth()->user()->name . ' 👋')</h1>
            
            <div class="flex items-center gap-6">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" class="bg-white border-none rounded-full py-2.5 pl-10 pr-4 w-64 text-sm focus:ring-2 focus:ring-[#C4F069] outline-none shadow-sm placeholder-gray-400" placeholder="Search courses">
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="text-right hidden md:block">
                        <p class="text-xs font-semibold text-[#1E1E2D]">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-gray-400 capitalize">{{ auth()->user()->role }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-white shadow-sm">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random" alt="User Avatar" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="flex-1 overflow-y-auto px-8 pb-8 custom-scrollbar">
            @if(session('success'))
                <div class="mb-6 p-4 bg-[#E5F9E0] border border-[#4CAF50] text-[#4CAF50] rounded-2xl text-sm font-medium flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-[#FFE5E5] border border-[#F26E6E] text-[#F26E6E] rounded-2xl text-sm font-medium flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @stack('scripts')
</body>
</html>
