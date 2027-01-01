<header x-data="{ menuOpen: false }" class="sticky top-0 z-30 bg-light-surface border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin h-16 lg:h-20 flex items-center justify-between gap-gutter-md">
        <!-- Brand Wordmark -->
        <a href="{{ route('home') }}" class="flex items-baseline gap-gutter-sm shrink-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary">
            <span class="font-display text-headline-md tracking-tight text-light-primary">JUWUU</span>
            <span class="hidden sm:inline font-mono text-label-sm uppercase text-light-on-surface-variant">ISBJ</span>
        </a>

        <!-- Desktop Navigation -->
        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center lg:gap-4 xl:gap-gutter-lg whitespace-nowrap">
            @php
                $navItems = [
                    ['label' => 'Beranda', 'route' => 'home', 'active' => 'home'],
                    ['label' => 'Profil', 'route' => 'profile', 'active' => 'profile'],
                    ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => 'study-programs.*'],
                    ['label' => 'Galeri Karya', 'route' => 'artworks.index', 'active' => 'artworks.*'],
                    ['label' => 'Agenda Pameran', 'route' => 'exhibitions.index', 'active' => 'exhibitions.*'],
                    ['label' => 'Berita', 'route' => 'news.index', 'active' => 'news.*'],
                    ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => 'announcements.*'],
                    ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => 'facilities.*'],
                    ['label' => 'Kontak', 'route' => 'contact', 'active' => 'contact'],
                ];
            @endphp

            @foreach($navItems as $nav)
                @php($isActive = request()->routeIs($nav['active']))
                <a href="{{ route($nav['route']) }}"
                    @if($isActive) aria-current="page" @endif
                    class="font-label text-label-lg transition-colors duration-150 {{ $isActive ? 'text-light-primary border-b-2 border-light-primary pb-1' : 'text-light-on-surface-variant hover:text-light-primary' }}">
                    {{ $nav['label'] }}
                </a>
            @endforeach
        </nav>

        <!-- Auth / Mobile Drawer Toggle -->
        <div class="flex items-center gap-gutter-sm shrink-0">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center justify-center px-gutter-md py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-label text-label-md hover:bg-light-secondary transition-colors duration-150">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center justify-center px-gutter-md py-gutter-sm bg-light-surface text-light-primary border border-light-outline-variant rounded-sm font-label text-label-md hover:bg-light-primary-container hover:border-light-primary transition-colors duration-150">
                    Masuk
                </a>
            @endauth

            <button type="button" @click="menuOpen = !menuOpen" :aria-expanded="menuOpen" aria-label="Buka menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 border border-light-outline-variant rounded-sm text-light-primary hover:bg-light-primary-container transition-colors">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path x-show="!menuOpen" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    <path x-show="menuOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Nav Drawer -->
    <div x-show="menuOpen" x-cloak x-transition.opacity class="lg:hidden border-t border-light-outline-variant bg-light-surface px-page-margin-mobile py-gutter-lg">
        <nav aria-label="Navigasi Seluler" class="flex flex-col gap-gutter-md">
            @foreach($navItems as $nav)
                @php($isActive = request()->routeIs($nav['active']))
                <a href="{{ route($nav['route']) }}"
                    @if($isActive) aria-current="page" @endif
                    class="font-label text-label-lg {{ $isActive ? 'text-light-primary font-semibold' : 'text-light-on-surface-variant hover:text-light-primary' }}">
                    {{ $nav['label'] }}
                </a>
            @endforeach

            <div class="pt-gutter-md mt-gutter-xs border-t border-light-outline-variant">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="w-full inline-flex items-center justify-center px-gutter-lg py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-label text-label-lg hover:bg-light-secondary transition-colors">
                        Dashboard Pengelola
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center px-gutter-lg py-gutter-sm bg-light-surface-container-lowest text-light-primary border border-light-outline-variant rounded-sm font-label text-label-lg hover:bg-light-primary-container hover:border-light-primary transition-colors">
                        Masuk Portal Pengelola
                    </a>
                @endauth
            </div>
        </nav>
    </div>
</header>
