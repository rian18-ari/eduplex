<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eduplex - @yield('title', 'Authentication')</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #F6F7FA; color: #1E1E2D; }
        .auth-sidebar { background-color: #1A1C29; }
    </style>
</head>
<body class="flex h-screen overflow-hidden antialiased">
    <!-- Sidebar -->
    <aside class="auth-sidebar w-1/3 h-full flex flex-col items-center justify-center py-6 px-4 rounded-r-[3rem] transition-all duration-300 relative z-20 shadow-2xl">
        <!-- Logo -->
        <div class="flex items-center gap-4 mb-8">
            <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center">
                <svg class="w-7 h-7 text-[#1A1C29]" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
            </div>
            <span class="text-white text-3xl font-bold tracking-wide">Eduplex</span>
        </div>
        <p class="text-[#8A8B9F] text-center max-w-xs mt-4">Empowering your learning journey with our modern platform.</p>
        
        <div class="mt-16 w-48 h-48 bg-[#C4F069] rounded-full opacity-10 blur-3xl absolute top-1/4 left-1/4"></div>
        <div class="mt-16 w-32 h-32 bg-[#F26E6E] rounded-full opacity-10 blur-2xl absolute bottom-1/4 right-1/4"></div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full relative overflow-y-auto items-center justify-center px-8">
        @yield('content')
    </main>
</body>
</html>
