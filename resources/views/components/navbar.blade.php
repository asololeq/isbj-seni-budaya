<header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-50 bg-[#142744]/95 backdrop-blur-md border-b border-white/10 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center space-x-3 group shrink-0">
            <span class="text-2xl font-black tracking-widest uppercase font-sans text-white group-hover:text-[#8AB9E8] transition-colors">
                JUWUU<span class="text-[#F5E5D9]">.</span>
            </span>
            <span class="hidden sm:inline-block text-[10px] uppercase tracking-widest text-[#8AB9E8] border-l border-white/20 pl-3">
                Institut Seni & Budaya
            </span>
        </a>

        <!-- Desktop Navigation -->
        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center lg:space-x-4 xl:space-x-6 text-sm font-medium whitespace-nowrap">
            <a href="{{ route('home') }}" class="hover:text-[#8AB9E8] transition-colors {{ request()->routeIs('home') ? 'text-[#8AB9E8] border-b border-[#8AB9E8] pb-1' : 'text-slate-300' }}">Beranda</a>
            <a href="{{ route('profile') }}" class="hover:text-[#8AB9E8] transition-colors {{ request()->routeIs('profile') ? 'text-[#8AB9E8] border-b border-[#8AB9E8] pb-1' : 'text-slate-300' }}">Profil</a>
            <a href="{{ route('study-programs.index') }}" class="hover:text-[#8AB9E8] transition-colors {{ request()->routeIs('study-programs.*') ? 'text-[#8AB9E8] border-b border-[#8AB9E8] pb-1' : 'text-slate-300' }}">Program Studi</a>
            <a href="{{ route('artworks.index') }}" class="hover:text-[#8AB9E8] transition-colors {{ request()->routeIs('artworks.*') ? 'text-[#8AB9E8] border-b border-[#8AB9E8] pb-1' : 'text-slate-300' }}">Galeri Karya</a>
            <a href="{{ route('exhibitions.index') }}" class="hover:text-[#8AB9E8] transition-colors {{ request()->routeIs('exhibitions.*') ? 'text-[#8AB9E8] border-b border-[#8AB9E8] pb-1' : 'text-slate-300' }}">Pameran</a>
            <a href="{{ route('news.index') }}" class="hover:text-[#8AB9E8] transition-colors {{ request()->routeIs('news.*') ? 'text-[#8AB9E8] border-b border-[#8AB9E8] pb-1' : 'text-slate-300' }}">Berita</a>
            <a href="{{ route('announcements.index') }}" class="hover:text-[#8AB9E8] transition-colors {{ request()->routeIs('announcements.*') ? 'text-[#8AB9E8] border-b border-[#8AB9E8] pb-1' : 'text-slate-300' }}">Pengumuman</a>
            <a href="{{ route('facilities.index') }}" class="hover:text-[#8AB9E8] transition-colors {{ request()->routeIs('facilities.*') ? 'text-[#8AB9E8] border-b border-[#8AB9E8] pb-1' : 'text-slate-300' }}">Fasilitas</a>
            <a href="{{ route('contact') }}" class="hover:text-[#8AB9E8] transition-colors {{ request()->routeIs('contact') ? 'text-[#8AB9E8] border-b border-[#8AB9E8] pb-1' : 'text-slate-300' }}">Kontak</a>
        </nav>

        <!-- CTA / Auth / Mobile Toggle -->
        <div class="flex items-center space-x-3 shrink-0">
            <a href="{{ route('artworks.index') }}" class="hidden xl:inline-flex items-center justify-center px-4 py-2.5 text-xs font-semibold uppercase tracking-wider bg-[#F5E5D9] text-[#142744] hover:bg-[#8AB9E8] hover:text-white transition-all">
                Jelajahi Karya
            </a>

            @auth
                <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center justify-center px-4 py-2.5 text-xs font-semibold uppercase tracking-wider border border-[#8AB9E8]/60 text-[#DCEEFF] hover:bg-[#8AB9E8] hover:text-[#142744] transition-all">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center justify-center px-4 py-2.5 text-xs font-semibold uppercase tracking-wider border border-white/25 text-white hover:bg-white/10 hover:border-[#8AB9E8] transition-all">
                    Masuk
                </a>
            @endauth

            <!-- Mobile menu button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" :aria-expanded="mobileMenuOpen" type="button" class="lg:hidden p-2 text-slate-300 hover:text-white focus:outline-none">
                <span class="sr-only">Buka Menu</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="mobileMenuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu dropdown -->
    <div x-show="mobileMenuOpen" x-cloak x-transition class="lg:hidden bg-[#142744] border-b border-white/10 px-4 pt-4 pb-6 space-y-2">
        <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'text-[#8AB9E8] bg-white/5' : 'text-slate-200 hover:bg-white/5' }}">Beranda</a>
        <a href="{{ route('profile') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('profile') ? 'text-[#8AB9E8] bg-white/5' : 'text-slate-200 hover:bg-white/5' }}">Profil</a>
        <a href="{{ route('study-programs.index') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('study-programs.*') ? 'text-[#8AB9E8] bg-white/5' : 'text-slate-200 hover:bg-white/5' }}">Program Studi</a>
        <a href="{{ route('artworks.index') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('artworks.*') ? 'text-[#8AB9E8] bg-white/5' : 'text-slate-200 hover:bg-white/5' }}">Galeri Karya</a>
        <a href="{{ route('exhibitions.index') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('exhibitions.*') ? 'text-[#8AB9E8] bg-white/5' : 'text-slate-200 hover:bg-white/5' }}">Pameran</a>
        <a href="{{ route('news.index') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('news.*') ? 'text-[#8AB9E8] bg-white/5' : 'text-slate-200 hover:bg-white/5' }}">Berita</a>
        <a href="{{ route('announcements.index') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('announcements.*') ? 'text-[#8AB9E8] bg-white/5' : 'text-slate-200 hover:bg-white/5' }}">Pengumuman</a>
        <a href="{{ route('facilities.index') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('facilities.*') ? 'text-[#8AB9E8] bg-white/5' : 'text-slate-200 hover:bg-white/5' }}">Fasilitas</a>
        <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('contact') ? 'text-[#8AB9E8] bg-white/5' : 'text-slate-200 hover:bg-white/5' }}">Kontak</a>

        <div class="pt-4 mt-3 border-t border-white/10 flex flex-col gap-2">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="w-full text-center px-4 py-3 text-xs font-semibold uppercase tracking-wider bg-[#F5E5D9] text-[#142744] hover:bg-[#8AB9E8] hover:text-white transition-colors">
                    Dashboard Pengelola
                </a>
            @else
                <a href="{{ route('login') }}" class="w-full text-center px-4 py-3 text-xs font-semibold uppercase tracking-wider border border-white/25 text-white hover:bg-white/10 transition-colors">
                    Masuk Portal Pengelola
                </a>
            @endauth
        </div>
    </div>
</header>
