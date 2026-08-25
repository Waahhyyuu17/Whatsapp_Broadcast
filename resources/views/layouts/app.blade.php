<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'WA Blast') }} - @yield('title', 'Dashboard')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Inter"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        display: ['"Inter"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            50:  '#f4f6fb',
                            100: '#e6eaf5',
                            200: '#c7d1e6',
                            300: '#9aabc9',
                            400: '#6c81a8',
                            500: '#4a5d85',
                            600: '#354569',
                            700: '#263352',
                            800: '#1a2440',
                            900: '#121a30',
                            950: '#0a0f21',
                        },
                        gold: {
                            50:  '#fdf9ec',
                            100: '#faf0cc',
                            200: '#f2dd94',
                            300: '#e8c667',
                            400: '#dbab3f',
                            500: '#c6912a',
                            600: '#a67420',
                            700: '#835a1c',
                            800: '#6c491d',
                            900: '#5b3d1c',
                        },
                    },
                },
            },
        };
    </script>
    <!-- Font Awesome (dipakai terbatas, hanya untuk navigasi & kontrol fungsional) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        .font-display { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; font-weight: 700; letter-spacing: -0.01em; }
    </style>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('styles')
</head>
<body class="bg-navy-50 min-h-screen text-navy-900">

<div class="flex min-h-screen" x-data="{ sidebarOpen: true }">

    {{-- Sidebar --}}
    <aside class="relative bg-gradient-to-b from-navy-950 to-navy-800 text-white transition-all duration-300 flex-shrink-0"
           :class="sidebarOpen ? 'w-64' : 'w-20'">
        <div class="px-4 py-3 flex items-center gap-3 border-b border-white/10">
            <img src="{{ asset('images/logo.png') }}" alt="RS Kartika Husada Setu" class="w-20 h-20 object-contain flex-shrink-0">
            <span class="flex flex-col justify-center items-start leading-tight text-left" x-show="sidebarOpen" x-cloak>
                <span class="font-display font-semibold text-lg text-gold-200">WhatsApp</span>
                <span class="font-display font-semibold text-lg text-gold-200">Broadcast</span>
            </span>
        </div>

        <nav class="mt-6 px-3 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition border-l-2
                      {{ request()->routeIs('dashboard') ? 'bg-white/10 text-gold-300 border-gold-400' : 'text-navy-200 border-transparent hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-chart-line w-5 text-center text-xs"></i>
                <span x-show="sidebarOpen" x-cloak>Dashboard</span>
            </a>

            <a href="{{ route('contacts.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition border-l-2
                      {{ request()->routeIs('contacts.*') ? 'bg-white/10 text-gold-300 border-gold-400' : 'text-navy-200 border-transparent hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-address-book w-5 text-center text-xs"></i>
                <span x-show="sidebarOpen" x-cloak>Kontak</span>
            </a>

            <a href="{{ route('templates.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition border-l-2
                      {{ request()->routeIs('templates.*') ? 'bg-white/10 text-gold-300 border-gold-400' : 'text-navy-200 border-transparent hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-file-alt w-5 text-center text-xs"></i>
                <span x-show="sidebarOpen" x-cloak>Template</span>
            </a>

            <a href="{{ route('campaigns.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition border-l-2
                      {{ request()->routeIs('campaigns.*') ? 'bg-white/10 text-gold-300 border-gold-400' : 'text-navy-200 border-transparent hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-paper-plane w-5 text-center text-xs"></i>
                <span x-show="sidebarOpen" x-cloak>Campaign</span>
            </a>

            <a href="{{ route('info') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition border-l-2
                      {{ request()->routeIs('info') ? 'bg-white/10 text-gold-300 border-gold-400' : 'text-navy-200 border-transparent hover:bg-white/5 hover:text-white' }}">
                <i class="fas fa-circle-info w-5 text-center text-xs"></i>
                <span x-show="sidebarOpen" x-cloak>Info</span>
            </a>
        </nav>

        <div class="absolute bottom-4 left-0 right-0 px-3" :style="sidebarOpen ? 'width:16rem' : 'width:5rem'">
            <div class="bg-white/5 border border-white/10 rounded-lg p-3" x-show="sidebarOpen" x-cloak>
                <div class="text-xs text-navy-300 mb-1 uppercase tracking-wide">Kuota Hari Ini</div>
                <div class="text-lg font-semibold text-gold-200">{{ \App\Models\SendingLog::remainingQuota() }} / {{ config('whatsapp.anti_ban.daily_limit') }}</div>
                <div class="w-full bg-navy-950 rounded-full h-1.5 mt-2">
                    @php $pct = config('whatsapp.anti_ban.daily_limit') > 0 ? (1 - \App\Models\SendingLog::remainingQuota() / config('whatsapp.anti_ban.daily_limit')) * 100 : 0; @endphp
                    <div class="bg-gold-400 h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Topbar --}}
        <header class="bg-white border-b border-navy-100 px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="text-navy-400 hover:text-navy-700">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="font-display text-xl font-semibold text-navy-900">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <span class="text-navy-500">
                    Anti-Ban <span class="text-gold-600 font-medium">Aktif</span>
                </span>
                <span class="text-navy-500">
                    Gateway <span class="text-navy-800 font-medium">{{ ucfirst(config('whatsapp.gateway')) }}</span>
                </span>
            </div>
        </header>

        {{-- Flash Messages --}}
        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="mb-4 bg-white border-l-4 border-gold-400 text-navy-800 px-4 py-3 rounded-r-lg shadow-sm flex items-center justify-between"
                     x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                    <span>{{ session('success') }}</span>
                    <button @click="show = false" class="text-navy-400 hover:text-navy-600 text-sm ml-4">Tutup</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-white border-l-4 border-red-400 text-red-700 px-4 py-3 rounded-r-lg shadow-sm flex items-center justify-between"
                     x-data="{ show: true }" x-show="show">
                    <span>{{ session('error') }}</span>
                    <button @click="show = false" class="text-red-400 hover:text-red-600 text-sm ml-4">Tutup</button>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-4 bg-white border-l-4 border-navy-300 text-navy-700 px-4 py-3 rounded-r-lg shadow-sm flex items-center justify-between"
                     x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                    <span>{{ session('info') }}</span>
                    <button @click="show = false" class="text-navy-400 hover:text-navy-600 text-sm ml-4">Tutup</button>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 bg-white border-l-4 border-red-400 text-red-700 px-4 py-3 rounded-r-lg shadow-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="px-6 py-4 border-t border-navy-100 text-center text-xs text-navy-400 bg-white">
            &copy; 2026 Wahyu Ardiansyah. Dirancang dan dikembangkan secara mandiri dengan PHP dan secangkir kopi.
        </footer>
    </div>
</div>

@stack('scripts')
</body>
</html>
