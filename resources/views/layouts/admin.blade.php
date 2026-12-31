<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Panel Pengelola' }} — JUWUU.</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body x-data="{ sidebarOpen: false }" class="bg-[#F8FAFC] text-[#142744] font-sans antialiased min-h-screen flex flex-col lg:flex-row">

    <!-- Mobile Top Header -->
    <header class="lg:hidden sticky top-0 z-40 bg-[#142744] text-white border-b border-white/10 h-16 px-4 flex items-center justify-between">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-2">
            <span class="font-bold tracking-widest uppercase text-lg">JUWUU<span class="text-[#F5E5D9]">.</span></span>
            <span class="text-[10px] font-mono uppercase tracking-wider bg-[#8AB9E8]/20 text-[#DCEEFF] px-2 py-0.5 rounded-sm">{{ auth()->user()->role }}</span>
        </a>
        <button @click="sidebarOpen = !sidebarOpen" :aria-expanded="sidebarOpen" type="button" class="p-2 border border-white/20 rounded-sm text-white hover:bg-white/10">
            <span class="sr-only">Toggle Navigasi</span>
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path x-show="!sidebarOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                <path x-show="sidebarOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </header>

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-[#142744]/60 lg:hidden"></div>

    <!-- Sidebar Navigation -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed lg:sticky top-0 left-0 z-50 w-64 h-screen bg-[#142744] text-white flex flex-col justify-between shrink-0 transition-transform duration-200 ease-out border-r border-white/10 overflow-y-auto">
        <div>
            <!-- Brand Header -->
            <div class="h-20 px-6 flex items-center justify-between border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="block">
                    <span class="text-xl font-black tracking-widest uppercase text-white">JUWUU<span class="text-[#F5E5D9]">.</span></span>
                    <span class="block text-[10px] font-mono uppercase tracking-widest text-[#8AB9E8] mt-0.5">Portal Pengelola</span>
                </a>
                <span class="text-[10px] font-mono uppercase tracking-wider bg-white/10 text-[#DCEEFF] px-2 py-1 rounded-sm">
                    {{ auth()->user()->role }}
                </span>
            </div>

            <!-- Menu Links -->
            <nav aria-label="Menu Pengelola" class="p-4 space-y-6 text-sm">
                <div>
                    <span class="px-3 text-[10px] font-mono uppercase tracking-widest text-[#8AB9E8] block mb-2">Utama</span>
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center px-3 py-2.5 rounded-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#DCEEFF] text-[#142744] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                        Dashboard
                    </a>
                </div>

                <div>
                    <span class="px-3 text-[10px] font-mono uppercase tracking-widest text-[#8AB9E8] block mb-2">Publikasi & Kurasi</span>
                    <div class="space-y-1">
                        <a href="{{ route('admin.news.index') }}"
                            class="flex items-center px-3 py-2.5 rounded-sm font-medium transition-colors {{ request()->routeIs('admin.news.*') ? 'bg-[#DCEEFF] text-[#142744] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                            Berita Kampus
                        </a>
                        <a href="{{ route('admin.announcements.index') }}"
                            class="flex items-center px-3 py-2.5 rounded-sm font-medium transition-colors {{ request()->routeIs('admin.announcements.*') ? 'bg-[#DCEEFF] text-[#142744] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                            Pengumuman
                        </a>
                        <a href="{{ route('admin.artworks.index') }}"
                            class="flex items-center px-3 py-2.5 rounded-sm font-medium transition-colors {{ request()->routeIs('admin.artworks.*') ? 'bg-[#DCEEFF] text-[#142744] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                            Galeri Karya
                        </a>
                        <a href="{{ route('admin.exhibitions.index') }}"
                            class="flex items-center px-3 py-2.5 rounded-sm font-medium transition-colors {{ request()->routeIs('admin.exhibitions.*') ? 'bg-[#DCEEFF] text-[#142744] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                            Agenda Pameran
                        </a>
                    </div>
                </div>

                @if(auth()->user()->isAdmin())
                    <div>
                        <span class="px-3 text-[10px] font-mono uppercase tracking-widest text-[#8AB9E8] block mb-2">Institusi & Sistem</span>
                        <div class="space-y-1">
                            <a href="{{ route('admin.study-programs.index') }}"
                                class="flex items-center px-3 py-2.5 rounded-sm font-medium transition-colors {{ request()->routeIs('admin.study-programs.*') ? 'bg-[#DCEEFF] text-[#142744] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                                Program Studi
                            </a>
                            <a href="{{ route('admin.facilities.index') }}"
                                class="flex items-center px-3 py-2.5 rounded-sm font-medium transition-colors {{ request()->routeIs('admin.facilities.*') ? 'bg-[#DCEEFF] text-[#142744] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                                Fasilitas Kampus
                            </a>
                            <a href="{{ route('admin.users.index') }}"
                                class="flex items-center px-3 py-2.5 rounded-sm font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-[#DCEEFF] text-[#142744] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                                Manajemen Pengguna
                            </a>
                        </div>
                    </div>
                @endif
            </nav>
        </div>

        <!-- Bottom User Profile & Actions -->
        <div class="p-4 border-t border-white/10 space-y-3 bg-[#142744]">
            <div class="px-2">
                <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-[11px] font-mono text-slate-300 truncate">{{ auth()->user()->email }}</p>
            </div>
            <div class="flex flex-col gap-2">
                <a href="{{ route('home') }}" class="w-full text-center px-3 py-2 text-xs font-medium border border-white/20 rounded-sm text-[#DCEEFF] hover:bg-white/10 transition-colors">
                    &nearr; Lihat Portal Publik
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full px-3 py-2 text-xs font-semibold uppercase tracking-wider bg-[#F5E5D9] text-[#142744] hover:bg-[#8AB9E8] hover:text-white rounded-sm transition-colors">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 min-w-0 flex flex-col">
        <!-- Page Header -->
        <header class="bg-white border-b border-[#C5C6CE] px-4 sm:px-8 py-6">
            <div class="max-w-6xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    @if(!empty($eyebrow))
                        <span class="text-[11px] font-mono uppercase tracking-widest text-[#30628C] block mb-1">{{ $eyebrow }}</span>
                    @endif
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#142744]">{{ $heading ?? ($title ?? 'Dashboard') }}</h1>
                    @if(!empty($subheading))
                        <p class="text-sm text-[#44474D] mt-1">{{ $subheading }}</p>
                    @endif
                </div>
                @hasSection('actions')
                    <div class="flex items-center gap-3 shrink-0">
                        @yield('actions')
                    </div>
                @endif
            </div>
        </header>

        <!-- Flash Messages & Content -->
        <main class="flex-1 px-4 sm:px-8 py-8">
            <div class="max-w-6xl mx-auto space-y-6">
                @if(session('success'))
                    <div role="status" class="p-4 bg-[#DCEEFF] border border-[#142744]/30 text-[#142744] rounded-sm text-sm flex items-center justify-between">
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div role="alert" class="p-4 bg-red-50 border border-[#BA1A1A]/40 text-[#BA1A1A] rounded-sm text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div role="alert" class="p-4 bg-red-50 border border-[#BA1A1A]/40 text-[#BA1A1A] rounded-sm text-sm">
                        <p class="font-semibold mb-1">Terdapat kesalahan pada input formulir:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>
