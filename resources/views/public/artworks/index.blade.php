@extends('layouts.app', ['title' => 'Galeri Karya — Institut Seni dan Budaya Juwuu'])

@section('content')
<!-- Editorial Page Header + Search & Category Filter -->
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pt-section pb-gutter-xl border-b border-light-outline-variant">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span class="font-mono text-label-sm uppercase text-light-secondary">ARSIP KURATORIAL ISBJ</span>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">Galeri Karya</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                Dokumentasi karya pilihan mahasiswa dan dosen lintas studio dalam medium seni rupa, instalasi, tekstil kontemporer, keramik, desain, dan seni media baru.
            </p>
        </div>

        <!-- Pencarian & Filter Media -->
        <div class="lg:col-span-5">
            <form method="GET" action="{{ route('artworks.index') }}" class="flex flex-col gap-gutter-sm">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <label for="artwork-search" class="font-label text-label-md text-light-on-surface">Cari Karya, Kreator, atau Media</label>
                <div class="flex flex-col sm:flex-row gap-gutter-sm">
                    <div class="relative flex-1 flex items-center">
                        <svg class="w-4 h-4 absolute left-3 text-light-on-surface-variant pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input id="artwork-search" type="search" name="search" value="{{ request('search') }}" placeholder="Judul karya atau kreator..."
                            class="w-full pl-9 pr-gutter-md py-gutter-sm bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded-sm font-body text-body-md placeholder:text-light-on-surface-variant focus:border-light-primary focus:outline-none">
                    </div>
                    <button type="submit" class="px-gutter-md py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-label text-label-md hover:bg-light-secondary transition-colors">
                        Cari
                    </button>
                </div>

                @if($mediums->isNotEmpty())
                    <div class="flex items-center gap-gutter-sm">
                        <select name="medium" onchange="this.form.submit()" aria-label="Filter media karya"
                            class="flex-1 px-gutter-md py-gutter-xs bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded-sm font-label text-label-md focus:border-light-primary focus:outline-none">
                            <option value="">Semua Media / Material</option>
                            @foreach($mediums as $med)
                                <option value="{{ $med }}" @selected(request('medium') === $med)>{{ $med }}</option>
                            @endforeach
                        </select>
                        @if(request()->hasAny(['category', 'medium', 'search']))
                            <a href="{{ route('artworks.index') }}" class="px-gutter-md py-gutter-xs border border-light-outline-variant rounded-sm font-label text-label-md text-light-primary hover:bg-light-primary-container">
                                Reset
                            </a>
                        @endif
                    </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Filter Kategori Chips -->
    @if($categories->isNotEmpty())
        <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xl" role="group" aria-label="Filter kategori karya">
            <a href="{{ route('artworks.index', array_filter(['medium' => request('medium'), 'search' => request('search')])) }}"
                class="inline-flex items-center px-gutter-md py-gutter-sm border rounded-full font-label text-label-md transition-colors duration-150 {{ !request('category') ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface-container-lowest text-light-on-surface border-light-outline-variant hover:bg-light-primary-container hover:border-light-primary' }}">
                Semua
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('artworks.index', array_filter(['category' => $cat, 'medium' => request('medium'), 'search' => request('search')])) }}"
                    class="inline-flex items-center px-gutter-md py-gutter-sm border rounded-full font-label text-label-md transition-colors duration-150 {{ request('category') === $cat ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface-container-lowest text-light-on-surface border-light-outline-variant hover:bg-light-primary-container hover:border-light-primary' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    @endif
</section>

<!-- Editorial Asymmetric Gallery Grid -->
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section" x-data="{ expandedArtwork: null }">
    @if($artworks->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-start">
            @foreach($artworks as $art)
                @php
                    $pattern = $loop->index % 4;
                    $spanClass = match ($pattern) {
                        0 => 'md:col-span-5',
                        1 => 'md:col-span-7',
                        2 => 'md:col-span-8',
                        default => 'md:col-span-4',
                    };
                    $aspectClass = match ($pattern) {
                        0 => 'aspect-[3/4]',
                        1 => 'aspect-[4/3]',
                        2 => 'aspect-[16/9]',
                        default => 'aspect-square',
                    };
                @endphp

                <article class="{{ $spanClass }} bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-primary rounded-sm overflow-hidden flex flex-col transition-colors">
                    <a href="{{ route('artworks.show', $art->slug) }}" class="block overflow-hidden border-b border-light-outline-variant bg-light-surface-container-low group">
                        @if($art->image_url)
                            <img src="{{ $art->image_url }}" alt="{{ $art->title }} oleh {{ $art->artist_name }}"
                                class="w-full {{ $aspectClass }} object-cover group-hover:scale-[1.02] transition-transform duration-300">
                        @else
                            <div class="w-full {{ $aspectClass }} flex items-center justify-center font-mono text-label-sm text-light-on-surface-variant">
                                VISUAL KARYA
                            </div>
                        @endif
                    </a>

                    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                        <div class="flex items-baseline justify-between gap-gutter-md">
                            <span class="font-mono text-label-sm uppercase text-light-secondary">{{ $art->category }}</span>
                            <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">{{ $art->year ?? '' }}</span>
                        </div>
                        <h2 class="font-headline text-headline-md text-light-on-surface">
                            <a href="{{ route('artworks.show', $art->slug) }}" class="hover:text-light-secondary transition-colors">{{ $art->title }}</a>
                        </h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            {{ $art->artist_name }}{{ $art->medium ? ' · ' . $art->medium : '' }}
                        </p>

                        <div class="pt-gutter-sm mt-gutter-xs border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                            <a href="{{ route('artworks.show', $art->slug) }}" class="font-label text-label-md text-light-primary hover:text-light-secondary border-b border-light-primary pb-0.5">
                                Detail Karya &rarr;
                            </a>
                            <button type="button" @click="expandedArtwork = (expandedArtwork === {{ $art->id }} ? null : {{ $art->id }})"
                                :aria-expanded="expandedArtwork === {{ $art->id }}"
                                class="font-mono text-label-sm uppercase text-light-on-surface-variant hover:text-light-primary">
                                <span x-text="expandedArtwork === {{ $art->id }} ? 'Tutup' : 'Perluas View'">Perluas View</span>
                            </button>
                        </div>
                    </div>

                    <!-- Inline Curatorial Accordion (Single Active) -->
                    <div x-show="expandedArtwork === {{ $art->id }}" x-cloak x-transition class="bg-light-primary-container text-light-on-primary-container p-gutter-lg border-t border-light-outline-variant flex flex-col gap-gutter-sm">
                        <span class="font-mono text-label-sm uppercase text-light-secondary">CATATAN KURATORIAL</span>
                        <p class="font-body text-body-md text-light-on-primary-container">
                            {{ $art->description ?: 'Karya seni oleh ' . $art->artist_name . ' dalam kategori ' . $art->category . '.' }}
                        </p>
                        <a href="{{ route('artworks.show', $art->slug) }}" class="font-label text-label-md text-light-primary font-semibold hover:underline w-fit">
                            Buka Halaman Karya Lengkap &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        @if($artworks->hasPages())
            <div class="pt-gutter-xl mt-gutter-xl border-t border-light-outline-variant">
                {{ $artworks->links() }}
            </div>
        @endif
    @else
        <x-empty-state
            title="Karya Tidak Ditemukan"
            message="{{ request()->hasAny(['category', 'medium', 'search']) ? 'Tidak ada karya yang sesuai dengan filter atau pencarian Anda.' : 'Belum ada karya seni yang dipublikasikan pada galeri.' }}"
        />
    @endif
</section>
@endsection
