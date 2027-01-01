@extends('layouts.app', ['title' => 'Beranda — Institut Seni dan Budaya Juwuu (JUWUU.)'])

@section('content')
<!-- Hero Section: Asymmetric Editorial + Contemporary Installation -->
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-gutter-xl lg:py-section">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
        <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
            <span class="font-mono text-label-sm uppercase text-light-secondary">INSTITUT SENI DAN BUDAYA JUWUU</span>
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">
                Arsitektur Gagasan, Seni Kontemporer, dan Riset Budaya.
            </h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                Ruang akademik bagi seniman, perancang, dan peneliti budaya untuk menguji batas medium, merawat ingatan kolektif, serta melahirkan karya lintas disiplin.
            </p>
            <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-gutter-md pt-gutter-sm">
                <a href="{{ route('artworks.index') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md bg-light-primary text-light-on-primary rounded-sm font-label text-label-lg hover:bg-light-secondary transition-colors duration-150">
                    <span>Jelajahi Galeri Karya</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
                <a href="{{ route('exhibitions.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-gutter-md bg-light-surface text-light-primary border border-light-outline-variant rounded-sm font-label text-label-lg hover:bg-light-primary-container hover:border-light-primary transition-colors duration-150">
                    <span>Lihat Agenda Pameran</span>
                </a>
            </div>
        </div>

        <div class="lg:col-span-5">
            @if($heroArtwork)
                <figure class="border border-light-outline-variant rounded-sm overflow-hidden bg-light-primary-container">
                    <a href="{{ route('artworks.show', $heroArtwork->slug) }}" class="block group overflow-hidden">
                        @if($heroArtwork->image_url)
                            <img src="{{ $heroArtwork->image_url }}" alt="{{ $heroArtwork->title }} oleh {{ $heroArtwork->artist_name }}"
                                class="w-full aspect-[4/3] object-cover group-hover:scale-[1.02] transition-transform duration-300">
                        @else
                            <div class="w-full aspect-[4/3] bg-light-primary-container flex items-center justify-center p-gutter-xl text-center">
                                <span class="font-display text-headline-md text-light-primary">{{ $heroArtwork->title }}</span>
                            </div>
                        @endif
                    </a>
                    <figcaption class="px-gutter-md py-gutter-sm bg-light-surface-container-lowest border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                        <span class="font-mono text-label-sm uppercase text-light-on-surface-variant truncate">
                            {{ $heroArtwork->title }} &mdash; {{ $heroArtwork->artist_name }}
                        </span>
                        <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums shrink-0">
                            {{ $heroArtwork->year ?? $heroArtwork->category }}
                        </span>
                    </figcaption>
                </figure>
            @else
                <figure class="border border-light-outline-variant rounded-sm overflow-hidden bg-light-primary-container">
                    <div class="w-full aspect-[4/3] p-gutter-xl flex flex-col justify-between bg-light-primary-container">
                        <span class="font-mono text-label-sm uppercase text-light-secondary">INSTALASI KURATORIAL</span>
                        <div>
                            <p class="font-display text-headline-md text-light-primary mb-gutter-xs">Ruang Eksperimen Artistik JUWUU</p>
                            <p class="font-body text-body-md text-light-on-primary-container">Eksplorasi bentuk, ruang, dan materialitas kontemporer.</p>
                        </div>
                    </div>
                    <figcaption class="px-gutter-md py-gutter-sm bg-light-surface-container-lowest border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                        <span class="font-mono text-label-sm text-light-on-surface-variant">ATRIUM UTAMA ISBJ</span>
                        <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">{{ date('Y') }}</span>
                    </figcaption>
                </figure>
            @endif
        </div>
    </div>
</section>

<!-- Pengenalan Institusi & Visi-Misi -->
<section class="border-t border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-5 bg-light-primary-container text-light-on-primary-container p-gutter-lg lg:p-gutter-xl rounded-sm border border-light-outline-variant flex flex-col justify-between gap-gutter-lg">
                <div class="flex flex-col gap-gutter-md">
                    <span class="font-mono text-label-sm uppercase text-light-on-primary-container">TENTANG ISBJ</span>
                    <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-primary-container text-balance">
                        Lembaga Pendidikan Tinggi Seni Berbasis Praktik Kuratorial.
                    </h2>
                    <p class="font-body text-body-md text-light-on-primary-container text-pretty">
                        Didirikan sebagai pusat eksperimentasi artistik dan kajian kebudayaan, Institut Seni dan Budaya Juwuu (JUWUU) memadukan studio penciptaan fisik dengan laboratorium media baru.
                    </p>
                </div>
                <a href="{{ route('profile') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:text-light-secondary w-fit border-b border-light-primary pb-1 transition-colors">
                    <span>Pelajari Profil Institusi</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8M17 7v9" />
                    </svg>
                </a>
            </div>

            <div class="lg:col-span-7 flex flex-col justify-between gap-gutter-xl">
                <div class="border-b border-light-outline-variant pb-gutter-lg flex flex-col gap-gutter-sm">
                    <span class="font-mono text-label-sm uppercase text-light-secondary">VISI INSTITUSI</span>
                    <p class="font-headline text-title-lg text-light-on-surface text-pretty">
                        Menjadi rujukan utama pendidikan seni kontemporer dan riset budaya yang kritis terhadap materialitas, teknologi, dan ekosistem sosial.
                    </p>
                </div>

                <div class="flex flex-col gap-gutter-md">
                    <span class="font-mono text-label-sm uppercase text-light-secondary">MISI UTAMA</span>
                    <ul class="flex flex-col divide-y divide-light-outline-variant">
                        <li class="py-gutter-md flex items-baseline gap-gutter-lg">
                            <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">01</span>
                            <span class="font-body text-body-md text-light-on-surface">Menyelenggarakan pendidikan seni berbasis studio, riset lapangan, dan wacana kuratorial terbuka.</span>
                        </li>
                        <li class="py-gutter-md flex items-baseline gap-gutter-lg">
                            <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">02</span>
                            <span class="font-body text-body-md text-light-on-surface">Mengarsipkan dan mendistribusikan karya mahasiswa serta dosen melalui galeri publik dan pameran berkala.</span>
                        </li>
                        <li class="py-gutter-md flex items-baseline gap-gutter-lg">
                            <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">03</span>
                            <span class="font-body text-body-md text-light-on-surface">Membangun jejaring kolaborasi antar-seniman, kurator, dan komunitas budaya lokal maupun internasional.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Galeri Karya Pilihan dengan Interaksi Ekspansi Tunggal -->
<section id="galeri-beranda" x-data="{ activeArtwork: null }" class="border-t border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section flex flex-col gap-gutter-xl">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md border-b border-light-outline-variant pb-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-mono text-label-sm uppercase text-light-secondary">GALERI KARYA TERPILIH</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Eksplorasi Studio &amp; Arsip</h2>
            </div>
            <div class="flex flex-col sm:items-end gap-gutter-xs">
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md sm:text-right">
                    Klik salah satu karya di bawah untuk memperluas catatan kuratorial secara langsung.
                </p>
                <a href="{{ route('artworks.index') }}" class="font-label text-label-lg text-light-primary border-b border-light-primary pb-0.5 hover:text-light-secondary w-fit">
                    Lihat Seluruh Galeri Karya
                </a>
            </div>
        </div>

        @if($featuredArtworks->isNotEmpty())
            <!-- Panel Ekspansi Karya Tunggal -->
            <div x-show="activeArtwork !== null" x-cloak x-transition class="bg-light-surface-container-lowest border border-light-primary rounded-sm p-gutter-lg lg:p-gutter-xl">
                <div class="flex items-center justify-between gap-gutter-md border-b border-light-outline-variant pb-gutter-md mb-gutter-lg">
                    <span class="font-mono text-label-sm uppercase text-light-secondary">PRATINJAU KARYA DIPERLUAS</span>
                    <button type="button" @click="activeArtwork = null" aria-label="Tutup pratinjau karya"
                        class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs bg-light-surface text-light-primary border border-light-outline-variant rounded-sm font-label text-label-md hover:bg-light-primary hover:text-light-on-primary transition-colors">
                        <span>Tutup</span>
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                @foreach($featuredArtworks as $art)
                    <div x-show="activeArtwork === {{ $art->id }}" x-cloak class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                        <div class="lg:col-span-5">
                            @if($art->image_url)
                                <img src="{{ $art->image_url }}" alt="{{ $art->title }} oleh {{ $art->artist_name }}"
                                    class="w-full aspect-[4/3] object-cover rounded-sm border border-light-outline-variant">
                            @endif
                        </div>
                        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                            <span class="font-mono text-label-sm uppercase text-light-secondary tabular-nums">
                                {{ $art->category }}{{ $art->year ? ' · ' . $art->year : '' }}
                            </span>
                            <h3 class="font-headline text-headline-md text-light-on-surface">{{ $art->title }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                {{ $art->description ?: 'Karya kuratorial oleh ' . $art->artist_name . ' dalam kategori ' . $art->category . '.' }}
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md py-gutter-md border-y border-light-outline-variant">
                                <div>
                                    <span class="font-mono text-label-sm text-light-on-surface-variant block">KREATOR</span>
                                    <span class="font-body text-body-md text-light-on-surface">{{ $art->artist_name }}</span>
                                </div>
                                <div>
                                    <span class="font-mono text-label-sm text-light-on-surface-variant block">MEDIA</span>
                                    <span class="font-body text-body-md text-light-on-surface">{{ $art->medium ?: $art->category }}</span>
                                </div>
                            </div>
                            <div>
                                <a href="{{ route('artworks.show', $art->slug) }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-label text-label-lg hover:bg-light-secondary transition-colors">
                                    <span>Buka Detail Karya</span>
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Grid Karya Asimetris -->
            @php($firstArt = $featuredArtworks->first())
            @php($restArts = $featuredArtworks->slice(1)->values())
            <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-start">
                <!-- Karya Utama Kiri (Potret 3:4) -->
                <article @click="activeArtwork = (activeArtwork === {{ $firstArt->id }} ? null : {{ $firstArt->id }})"
                    role="button" tabindex="0"
                    @keydown.enter="activeArtwork = (activeArtwork === {{ $firstArt->id }} ? null : {{ $firstArt->id }})"
                    :aria-expanded="activeArtwork === {{ $firstArt->id }}"
                    :class="activeArtwork === {{ $firstArt->id }} ? 'border-light-primary bg-light-primary-container' : 'border-light-outline-variant bg-light-surface-container-lowest'"
                    class="{{ $restArts->isNotEmpty() ? 'md:col-span-4' : 'md:col-span-6' }} border rounded-sm overflow-hidden cursor-pointer transition-colors duration-150 hover:border-light-primary">
                    @if($firstArt->image_url)
                        <img src="{{ $firstArt->image_url }}" alt="{{ $firstArt->title }}" class="w-full aspect-[3/4] object-cover border-b border-light-outline-variant">
                    @endif
                    <div class="p-gutter-lg flex flex-col gap-gutter-xs">
                        <div class="flex items-baseline justify-between gap-gutter-sm">
                            <span class="font-mono text-label-sm uppercase text-light-secondary">{{ $firstArt->category }}</span>
                            <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">{{ $firstArt->year ?? '' }}</span>
                        </div>
                        <h3 class="font-headline text-title-lg text-light-on-surface">{{ $firstArt->title }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $firstArt->artist_name }}</p>
                    </div>
                </article>

                <!-- Kolom Kanan Asimetris (Karya 2 & 3) -->
                @if($restArts->isNotEmpty())
                    <div class="md:col-span-8 flex flex-col gap-gutter-lg">
                        @foreach($restArts as $idx => $art)
                            @if($idx === 0)
                                <article @click="activeArtwork = (activeArtwork === {{ $art->id }} ? null : {{ $art->id }})"
                                    role="button" tabindex="0"
                                    @keydown.enter="activeArtwork = (activeArtwork === {{ $art->id }} ? null : {{ $art->id }})"
                                    :aria-expanded="activeArtwork === {{ $art->id }}"
                                    :class="activeArtwork === {{ $art->id }} ? 'border-light-primary bg-light-primary-container' : 'border-light-outline-variant bg-light-surface-container-lowest'"
                                    class="border rounded-sm overflow-hidden cursor-pointer transition-colors duration-150 hover:border-light-primary">
                                    @if($art->image_url)
                                        <img src="{{ $art->image_url }}" alt="{{ $art->title }}" class="w-full aspect-[16/9] object-cover border-b border-light-outline-variant">
                                    @endif
                                    <div class="p-gutter-lg flex flex-col sm:flex-row sm:items-baseline justify-between gap-gutter-sm">
                                        <div>
                                            <span class="font-mono text-label-sm uppercase text-light-secondary block mb-gutter-xs tabular-nums">
                                                {{ $art->category }}{{ $art->year ? ' · ' . $art->year : '' }}
                                            </span>
                                            <h3 class="font-headline text-title-lg text-light-on-surface">{{ $art->title }}</h3>
                                        </div>
                                        <p class="font-body text-body-md text-light-on-surface-variant">
                                            {{ $art->artist_name }}{{ $art->medium ? ' — ' . $art->medium : '' }}
                                        </p>
                                    </div>
                                </article>
                            @else
                                <article @click="activeArtwork = (activeArtwork === {{ $art->id }} ? null : {{ $art->id }})"
                                    role="button" tabindex="0"
                                    @keydown.enter="activeArtwork = (activeArtwork === {{ $art->id }} ? null : {{ $art->id }})"
                                    :aria-expanded="activeArtwork === {{ $art->id }}"
                                    :class="activeArtwork === {{ $art->id }} ? 'border-light-primary bg-light-primary-container' : 'border-light-outline-variant bg-light-surface-container-lowest'"
                                    class="border rounded-sm overflow-hidden cursor-pointer transition-colors duration-150 hover:border-light-primary">
                                    <div class="grid grid-cols-1 sm:grid-cols-12 items-center">
                                        @if($art->image_url)
                                            <img src="{{ $art->image_url }}" alt="{{ $art->title }}" class="sm:col-span-6 w-full aspect-[16/9] object-cover sm:border-r border-b sm:border-b-0 border-light-outline-variant">
                                        @endif
                                        <div class="{{ $art->image_url ? 'sm:col-span-6' : 'sm:col-span-12' }} p-gutter-lg flex flex-col gap-gutter-xs">
                                            <span class="font-mono text-label-sm uppercase text-light-secondary tabular-nums">
                                                {{ $art->category }}{{ $art->year ? ' · ' . $art->year : '' }}
                                            </span>
                                            <h3 class="font-headline text-title-lg text-light-on-surface">{{ $art->title }}</h3>
                                            <p class="font-body text-body-md text-light-on-surface-variant">
                                                {{ $art->artist_name }}{{ $art->medium ? ' — ' . $art->medium : '' }}
                                            </p>
                                        </div>
                                    </div>
                                </article>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <x-empty-state title="Belum Ada Karya Terbit" message="Koleksi karya pilihan kurator akan segera ditampilkan." />
        @endif
    </div>
</section>

<!-- Agenda Pameran (7+5 Asymmetric Layout) -->
<section class="border-t border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
        <x-section-heading
            title="Program Kuratorial"
            subtitle="AGENDA PAMERAN"
            actionText="Lihat Semua Agenda"
            actionUrl="{{ route('exhibitions.index') }}"
        />

        @if($exhibitions->isNotEmpty())
            @php($mainExh = $exhibitions->first())
            @php($sideExhibitions = $exhibitions->slice(1))
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
                <article class="{{ $sideExhibitions->isNotEmpty() ? 'lg:col-span-7' : 'lg:col-span-12' }} border border-light-outline-variant rounded-sm overflow-hidden bg-light-surface">
                    @if($mainExh->image_url)
                        <a href="{{ route('exhibitions.show', $mainExh->slug) }}" class="block overflow-hidden border-b border-light-outline-variant">
                            <img src="{{ $mainExh->image_url }}" alt="{{ $mainExh->title }}" class="w-full aspect-[16/9] object-cover hover:scale-[1.02] transition-transform duration-300">
                        </a>
                    @endif
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                        @php($mStatus = $mainExh->temporal_status)
                        <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                            <span class="px-gutter-sm py-gutter-xs rounded-sm font-mono text-label-sm uppercase
                                {{ $mStatus === 'ongoing' ? 'bg-light-primary text-light-on-primary' : ($mStatus === 'upcoming' ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-light-surface-container text-light-on-surface-variant') }}">
                                {{ $mainExh->temporal_status_label }}
                            </span>
                            <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">
                                {{ $mainExh->start_date->format('d M Y') }} &ndash; {{ $mainExh->end_date->format('d M Y') }}
                            </span>
                        </div>
                        <h3 class="font-headline text-headline-md text-light-on-surface">
                            <a href="{{ route('exhibitions.show', $mainExh->slug) }}" class="hover:text-light-secondary transition-colors">{{ $mainExh->title }}</a>
                        </h3>
                        <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">
                            {{ $mainExh->location }} &middot; {{ $mainExh->description }}
                        </p>
                    </div>
                </article>

                @if($sideExhibitions->isNotEmpty())
                    <div class="lg:col-span-5 flex flex-col divide-y divide-light-outline-variant border-t border-b border-light-outline-variant">
                        @foreach($sideExhibitions as $exh)
                            @php($tStatus = $exh->temporal_status)
                            <article class="py-gutter-lg flex flex-col gap-gutter-xs">
                                <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                    <span class="px-gutter-sm py-gutter-xs rounded-sm font-mono text-label-sm uppercase
                                        {{ $tStatus === 'ongoing' ? 'bg-light-primary text-light-on-primary' : ($tStatus === 'upcoming' ? 'bg-light-tertiary-container text-light-on-tertiary-container' : 'bg-light-surface-container text-light-on-surface-variant') }}">
                                        {{ $exh->temporal_status_label }}
                                    </span>
                                    <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">
                                        {{ $exh->start_date->format('d M') }} &ndash; {{ $exh->end_date->format('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="font-headline text-title-lg text-light-on-surface">
                                    <a href="{{ route('exhibitions.show', $exh->slug) }}" class="hover:text-light-secondary transition-colors">{{ $exh->title }}</a>
                                </h3>
                                <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">
                                    {{ $exh->location }} &middot; {{ $exh->description }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <x-empty-state title="Belum Ada Agenda Pameran" message="Jadwal pameran kuratorial akan segera diumumkan." />
        @endif
    </div>
</section>

<!-- Berita & Pengumuman (7+5 Editorial Split) -->
<section class="border-t border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <!-- Berita -->
            <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                <div class="border-b border-light-outline-variant pb-gutter-md flex items-baseline justify-between gap-gutter-md">
                    <div>
                        <span class="font-mono text-label-sm uppercase text-light-secondary block mb-gutter-xs">JURNAL &amp; LIPUTAN</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Berita Kampus</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="font-label text-label-lg text-light-primary border-b border-light-primary pb-0.5 hover:text-light-secondary shrink-0">
                        Semua Berita
                    </a>
                </div>

                @if($news->isNotEmpty())
                    <div class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach($news as $item)
                            <article class="py-gutter-md flex flex-col gap-gutter-xs">
                                <span class="font-mono text-label-sm text-light-secondary uppercase tabular-nums">
                                    WARTA &middot; {{ ($item->published_at ?? $item->created_at)->format('d M Y') }}
                                </span>
                                <h3 class="font-headline text-title-lg text-light-on-surface">
                                    <a href="{{ route('news.show', $item->slug) }}" class="hover:text-light-secondary transition-colors">{{ $item->title }}</a>
                                </h3>
                                <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">
                                    {{ $item->excerpt ?: \Illuminate\Support\Str::limit($item->content, 160) }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                @else
                    <x-empty-state title="Belum Ada Berita" message="Liputan kegiatan kampus belum tersedia saat ini." />
                @endif
            </div>

            <!-- Pengumuman Resmi (Soft Peach Container) -->
            <div class="lg:col-span-5 bg-light-tertiary-container text-light-on-tertiary-container p-gutter-lg lg:p-gutter-xl rounded-sm border border-light-outline-variant flex flex-col gap-gutter-lg">
                <div class="border-b border-light-outline-variant pb-gutter-md flex items-baseline justify-between gap-gutter-sm">
                    <div>
                        <span class="font-mono text-label-sm uppercase text-light-on-tertiary-container block mb-gutter-xs">PENGUMUMAN RESMI</span>
                        <h2 class="font-headline text-headline-md text-light-on-tertiary-container">Informasi Akademik</h2>
                    </div>
                    <a href="{{ route('announcements.index') }}" class="font-mono text-label-sm uppercase text-light-primary hover:underline shrink-0">
                        SEMUA &rarr;
                    </a>
                </div>

                @if($announcements->isNotEmpty())
                    <ul class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach($announcements as $ann)
                            <li class="py-gutter-md first:pt-0 last:pb-0 flex flex-col gap-gutter-xs">
                                <span class="font-mono text-label-sm tabular-nums uppercase">
                                    {{ ($ann->published_at ?? $ann->created_at)->format('d M Y') }}
                                </span>
                                <h3 class="font-title text-title-md">
                                    <a href="{{ route('announcements.show', $ann->slug) }}" class="hover:text-light-secondary transition-colors">{{ $ann->title }}</a>
                                </h3>
                                <p class="font-body text-body-md text-light-on-tertiary-container line-clamp-2">
                                    {{ \Illuminate\Support\Str::limit($ann->content, 130) }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="font-body text-body-md text-light-on-tertiary-container">Belum ada pengumuman akademik terbaru.</p>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Program Studi & Fasilitas Studio (6+6 Thin-Rule Editorial Lists) -->
<section class="border-t border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <!-- Program Studi -->
            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <div class="border-b border-light-outline-variant pb-gutter-md flex items-baseline justify-between gap-gutter-md">
                    <div>
                        <span class="font-mono text-label-sm uppercase text-light-secondary block mb-gutter-xs">AKADEMIK</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Program Studi</h2>
                    </div>
                    <a href="{{ route('study-programs.index') }}" class="font-label text-label-lg text-light-primary border-b border-light-primary pb-0.5 hover:text-light-secondary shrink-0">
                        Semua Prodi
                    </a>
                </div>

                @if($studyPrograms->isNotEmpty())
                    <div class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach($studyPrograms as $prodi)
                            <a href="{{ route('study-programs.show', $prodi->slug) }}" class="py-gutter-md flex items-baseline justify-between gap-gutter-md group">
                                <div>
                                    <h3 class="font-headline text-title-lg text-light-on-surface group-hover:text-light-secondary transition-colors">{{ $prodi->name }}</h3>
                                    <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">
                                        {{ $prodi->description ?: \Illuminate\Support\Str::limit($prodi->content, 120) }}
                                    </p>
                                </div>
                                <span class="font-mono text-label-sm text-light-secondary shrink-0">&rarr;</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="font-body text-body-md text-light-on-surface-variant">Data program studi belum tersedia.</p>
                @endif
            </div>

            <!-- Fasilitas Studio -->
            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <div class="border-b border-light-outline-variant pb-gutter-md flex items-baseline justify-between gap-gutter-md">
                    <div>
                        <span class="font-mono text-label-sm uppercase text-light-secondary block mb-gutter-xs">INFRASTRUKTUR KAMPUS</span>
                        <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Fasilitas Studio</h2>
                    </div>
                    <a href="{{ route('facilities.index') }}" class="font-label text-label-lg text-light-primary border-b border-light-primary pb-0.5 hover:text-light-secondary shrink-0">
                        Semua Fasilitas
                    </a>
                </div>

                @if($facilities->isNotEmpty())
                    <div class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach($facilities as $facility)
                            <div class="py-gutter-md flex flex-col gap-gutter-xs">
                                <h3 class="font-headline text-title-lg text-light-on-surface">{{ $facility->name }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">
                                    {{ $facility->description ?: \Illuminate\Support\Str::limit($facility->content, 130) }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="font-body text-body-md text-light-on-surface-variant">Data fasilitas kampus belum tersedia.</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
