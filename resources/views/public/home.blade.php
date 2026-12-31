@extends('layouts.app', ['title' => 'Beranda — Institut Seni dan Budaya Juwuu (JUWUU.)'])

@section('content')
<!-- Hero Section -->
<section class="relative bg-[#142744] text-white overflow-hidden py-20 lg:py-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-8">
                <span class="inline-block text-xs uppercase tracking-[0.3em] text-[#8AB9E8] bg-white/5 px-3 py-1 border border-white/10 font-mono">
                    Contemporary Art Institution &bull; JUWUU.
                </span>
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black tracking-tight leading-[1.05]">
                    Masa Depan Seni, Budaya & <span class="text-[#F5E5D9] italic font-serif">Estetika</span> Kontemporer.
                </h1>
                <p class="text-lg text-slate-300 max-w-2xl font-light leading-relaxed">
                    Institut Seni dan Budaya Juwuu (JUWUU.) mendefinisikan ulang batas penciptaan artistik melalui persimpangan antara tradisi Nusantara, riset kuratorial, dan eksperimen futuristik.
                </p>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-4 sm:space-y-0 sm:space-x-4 pt-4">
                    <a href="{{ route('artworks.index') }}" class="inline-flex items-center justify-center px-8 py-4 text-xs font-bold uppercase tracking-widest bg-[#F5E5D9] text-[#142744] hover:bg-[#8AB9E8] hover:text-white transition-all">
                        Jelajahi Galeri Karya
                    </a>
                    <a href="{{ route('exhibitions.index') }}" class="inline-flex items-center justify-center px-8 py-4 text-xs font-bold uppercase tracking-widest border border-white/30 text-white hover:bg-white/10 transition-all">
                        Agenda Pameran
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="relative bg-[#142744] border border-white/15 p-4 sm:p-6">
                    @if($heroArtwork)
                        <a href="{{ route('artworks.show', $heroArtwork->slug) }}" class="block group">
                            <div class="aspect-[4/5] bg-slate-800 relative overflow-hidden">
                                @if($heroArtwork->image_url)
                                    <img src="{{ $heroArtwork->image_url }}" alt="{{ $heroArtwork->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-[#142744] via-[#142744]/20 to-transparent flex flex-col justify-end p-6">
                                    <span class="text-[11px] uppercase tracking-widest text-[#8AB9E8] font-mono mb-1">
                                        {{ $heroArtwork->is_featured ? 'Karya Unggulan' : $heroArtwork->category }}
                                    </span>
                                    <h3 class="text-2xl font-bold text-white group-hover:text-[#F5E5D9] transition-colors">{{ $heroArtwork->title }}</h3>
                                    <p class="text-xs text-slate-300 mt-1">Oleh {{ $heroArtwork->artist_name }}</p>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center justify-between text-xs text-slate-400 font-mono">
                                <span class="truncate pr-4">{{ $heroArtwork->medium ?? $heroArtwork->category }}</span>
                                <span>{{ $heroArtwork->year ?? '' }}</span>
                            </div>
                        </a>
                    @else
                        <div class="aspect-[4/5] bg-slate-900/80 border border-white/10 flex flex-col items-center justify-center p-8 text-center">
                            <span class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono mb-2">Instalasi Kuratorial</span>
                            <h3 class="text-2xl font-bold text-white mb-2">Ruang Eksperimen Artistik JUWUU.</h3>
                            <p class="text-xs text-slate-400">Publikasi karya seni civitas akademika Institut Seni dan Budaya Juwuu.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sambutan Institusi & Visi Misi -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            <div class="lg:col-span-5 space-y-6">
                <span class="text-xs uppercase tracking-widest text-[#142744]/60 font-semibold font-mono">Pimpinan Institusi</span>
                <h2 class="text-3xl sm:text-4xl font-black text-[#142744] tracking-tight">
                    Sambutan Rektor Institut Seni dan Budaya Juwuu
                </h2>
                <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                    "JUWUU. hadir sebagai ruang penciptaan bagi para kreator masa depan. Kami percaya bahwa seni bukan sekadar ekspresi estetik, melainkan instrumen esensial untuk membaca peradaban dan membentuk masa depan kemanusiaan."
                </p>
                <div>
                    <h4 class="font-bold text-[#142744]">Prof. Dr. Ariswara Juwono, M.Sn.</h4>
                    <p class="text-xs text-slate-500 font-mono mt-1">Rektor Institut Seni dan Budaya Juwuu</p>
                </div>
            </div>
            <div class="lg:col-span-7 bg-[#DCEEFF]/40 border border-[#C5C6CE] p-8 sm:p-12">
                <div class="space-y-6">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#30628C] font-mono block">Visi & Misi Utama</span>
                    <h3 class="text-2xl font-bold text-[#142744]">Pusat Keunggulan Seni & Budaya Global</h3>
                    <p class="text-slate-700 text-sm leading-relaxed">
                        Menyelenggarakan pendidikan tinggi seni yang inovatif, berbasis riset kultural mendalam, serta responsif terhadap perkembangan teknologi dan estetika kontemporer.
                    </p>
                    <a href="{{ route('profile') }}" class="inline-flex items-center text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#30628C] transition-colors group pt-2">
                        Baca Selengkapnya Tentang Profil Institusi
                        <svg class="ml-2 w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Karya Pilihan (Single-artwork expandable view) -->
<section class="py-24 bg-[#F8FAFC] border-t border-slate-200" x-data="{ expandedId: null }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-heading
            title="Karya Pilihan Kurator"
            subtitle="Kurasi Seni Kontemporer"
            actionText="Lihat Seluruh Galeri Karya"
            actionUrl="{{ route('artworks.index') }}"
        />

        @if($featuredArtworks->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($featuredArtworks as $art)
                    <article class="bg-white border border-slate-200 overflow-hidden group flex flex-col justify-between">
                        <div>
                            <a href="{{ route('artworks.show', $art->slug) }}" class="block aspect-[4/3] bg-slate-100 relative overflow-hidden">
                                @if($art->image_url)
                                    <img src="{{ $art->image_url }}" alt="{{ $art->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                                <span class="absolute top-3 left-3 text-[11px] uppercase tracking-widest font-mono text-[#142744] bg-white/95 px-2.5 py-1 border border-slate-200">
                                    {{ $art->category }}
                                </span>
                            </a>
                            <div class="p-6">
                                <div class="flex items-center justify-between text-xs text-slate-500 font-mono mb-2">
                                    <span>{{ $art->year ?? '-' }}</span>
                                    <span class="font-semibold text-[#142744]">{{ $art->artist_name }}</span>
                                </div>
                                <h3 class="text-xl font-bold text-[#142744] group-hover:text-[#30628C] transition-colors mb-2">
                                    <a href="{{ route('artworks.show', $art->slug) }}">{{ $art->title }}</a>
                                </h3>
                                @if($art->medium)
                                    <p class="text-xs text-slate-500 font-mono mb-2">Media: {{ $art->medium }}</p>
                                @endif
                                <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                                    {{ $art->description ?: 'Karya seni civitas akademika Institut Seni dan Budaya Juwuu.' }}
                                </p>
                            </div>
                        </div>

                        <div class="px-6 pb-6 pt-4 flex items-center justify-between border-t border-slate-100">
                            <a href="{{ route('artworks.show', $art->slug) }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#30628C] transition-colors">
                                Detail Karya &rarr;
                            </a>
                            <button type="button" @click="expandedId = expandedId === {{ $art->id }} ? null : {{ $art->id }}" class="text-xs font-mono text-slate-500 hover:text-[#142744]">
                                <span x-text="expandedId === {{ $art->id }} ? 'Tutup' : 'Perluas View'">Perluas View</span>
                            </button>
                        </div>

                        <!-- Expanded Info box (only one artwork expanded at a time) -->
                        <div x-show="expandedId === {{ $art->id }}" x-cloak x-transition class="bg-[#142744] text-white p-6 border-t border-white/10 space-y-3">
                            <div class="flex items-center justify-between">
                                <h4 class="text-[11px] uppercase tracking-widest text-[#8AB9E8] font-mono">Pratinjau Kuratorial</h4>
                                <button type="button" @click="expandedId = null" class="text-[11px] font-mono text-slate-300 hover:text-white">Tutup &times;</button>
                            </div>
                            <p class="text-xs text-slate-200 leading-relaxed">
                                {{ $art->description ?: 'Eksplorasi artistik karya ' . $art->artist_name . ' pada kategori ' . $art->category . '.' }}
                            </p>
                            <div class="text-[11px] font-mono text-slate-300 pt-1 space-y-1">
                                <div>Kreator: <span class="text-white">{{ $art->artist_name }}</span></div>
                                @if($art->medium)
                                    <div>Media: <span class="text-white">{{ $art->medium }}</span></div>
                                @endif
                            </div>
                            <a href="{{ route('artworks.show', $art->slug) }}" class="inline-block text-xs font-bold text-[#F5E5D9] hover:underline pt-1">Buka Halaman Penuh &rarr;</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <x-empty-state title="Belum Ada Karya Terbit" message="Koleksi karya unggulan akan segera ditampilkan setelah dikurasi oleh pengelola." />
        @endif
    </div>
</section>

<!-- Agenda Pameran, Berita & Pengumuman -->
<section class="py-24 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            <!-- Agenda Pameran -->
            <div class="lg:col-span-6 space-y-8">
                <x-section-heading
                    title="Agenda Pameran"
                    subtitle="Pameran & Pergelaran"
                    actionText="Semua Pameran"
                    actionUrl="{{ route('exhibitions.index') }}"
                />

                @if($exhibitions->isNotEmpty())
                    <div class="space-y-5">
                        @foreach($exhibitions as $exh)
                            @php($tStatus = $exh->temporal_status)
                            <article class="border border-slate-200 p-6 hover:border-[#142744] transition-colors group">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <span class="text-[10px] uppercase tracking-widest px-2.5 py-1 font-mono font-bold
                                        {{ $tStatus === 'ongoing' ? 'bg-[#142744] text-white' : ($tStatus === 'upcoming' ? 'bg-[#F5E5D9] text-[#221A13]' : 'bg-[#ECEEF0] text-[#44474D]') }}">
                                        {{ $exh->temporal_status_label }}
                                    </span>
                                    <span class="text-xs text-slate-500 font-mono">
                                        {{ $exh->start_date->format('d M Y') }} &ndash; {{ $exh->end_date->format('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="text-xl font-bold text-[#142744] group-hover:text-[#30628C] transition-colors mb-2">
                                    <a href="{{ route('exhibitions.show', $exh->slug) }}">{{ $exh->title }}</a>
                                </h3>
                                <p class="text-xs text-slate-600 line-clamp-2 mb-3">{{ $exh->description }}</p>
                                <p class="text-xs text-slate-500 font-mono">Lokasi: {{ $exh->location }}</p>
                            </article>
                        @endforeach
                    </div>
                @else
                    <x-empty-state title="Belum Ada Agenda Pameran" message="Jadwal pameran mendatang dan berlangsung belum tersedia saat ini." />
                @endif
            </div>

            <!-- Berita & Pengumuman -->
            <div class="lg:col-span-6 space-y-10">
                <div>
                    <x-section-heading
                        title="Berita Kampus"
                        subtitle="Warta Institusi"
                        actionText="Semua Berita"
                        actionUrl="{{ route('news.index') }}"
                    />

                    @if($news->isNotEmpty())
                        <div class="divide-y divide-slate-200">
                            @foreach($news as $item)
                                <article class="py-5 first:pt-0 group">
                                    <div class="flex items-center space-x-3 mb-1.5 text-xs font-mono text-slate-500">
                                        <span class="text-[#30628C] font-semibold uppercase">Berita</span>
                                        <span>&bull;</span>
                                        <span>{{ ($item->published_at ?? $item->created_at)->format('d M Y') }}</span>
                                    </div>
                                    <h3 class="text-lg font-bold text-[#142744] group-hover:text-[#30628C] transition-colors">
                                        <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                                    </h3>
                                    @if($item->excerpt)
                                        <p class="text-xs text-slate-600 mt-1.5 line-clamp-2">{{ $item->excerpt }}</p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @else
                        <x-empty-state title="Belum Ada Berita" message="Berita terbaru kampus belum dipublikasikan." />
                    @endif
                </div>

                <!-- Pengumuman Resmi -->
                <div class="bg-[#F5E5D9]/70 border border-[#C5C6CE] p-6 sm:p-8 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#142744]/15 pb-3">
                        <div>
                            <span class="text-[11px] font-mono uppercase tracking-widest text-[#4F453C] block">Edaran Resmi</span>
                            <h3 class="text-xl font-bold text-[#142744]">Pengumuman Akademik</h3>
                        </div>
                        <a href="{{ route('announcements.index') }}" class="text-xs font-bold uppercase tracking-wider text-[#142744] hover:underline">
                            Semua &rarr;
                        </a>
                    </div>

                    @if($announcements->isNotEmpty())
                        <ul class="divide-y divide-[#142744]/10">
                            @foreach($announcements as $ann)
                                <li class="py-3 first:pt-1 last:pb-0">
                                    <span class="text-[11px] font-mono text-[#4F453C] block">{{ ($ann->published_at ?? $ann->created_at)->format('d M Y') }}</span>
                                    <a href="{{ route('announcements.show', $ann->slug) }}" class="text-sm font-bold text-[#142744] hover:text-[#30628C] transition-colors">
                                        {{ $ann->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-xs text-[#4F453C]">Belum ada pengumuman resmi saat ini.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Studi & Fasilitas Highlights -->
<section class="py-24 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
        <!-- Program Studi -->
        <div>
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 pb-6 border-b border-white/10">
                <div>
                    <span class="text-xs uppercase tracking-widest text-[#8AB9E8] font-semibold mb-2 block font-mono">Pendidikan Tinggi Seni</span>
                    <h2 class="text-3xl sm:text-4xl font-black text-white">Program Studi</h2>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="{{ route('study-programs.index') }}" class="text-xs font-bold uppercase tracking-widest text-[#F5E5D9] hover:text-white transition-colors">
                        Lihat Semua Program Studi &rarr;
                    </a>
                </div>
            </div>

            @if($studyPrograms->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($studyPrograms as $prodi)
                        <div class="bg-white/5 border border-white/10 p-8 hover:border-[#8AB9E8] transition-all group flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] font-mono uppercase tracking-widest text-[#8AB9E8] block mb-2">Program Studi JUWUU.</span>
                                <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-[#F5E5D9] transition-colors">{{ $prodi->name }}</h3>
                                <p class="text-xs text-slate-300 leading-relaxed mb-6 line-clamp-3">
                                    {{ $prodi->description ?: \Illuminate\Support\Str::limit($prodi->content, 140) }}
                                </p>
                            </div>
                            <a href="{{ route('study-programs.show', $prodi->slug) }}" class="text-xs font-bold uppercase tracking-widest text-[#F5E5D9] hover:underline">
                                Informasi Kurikulum &rarr;
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-300">Data program studi belum tersedia.</p>
            @endif
        </div>

        <!-- Fasilitas Kampus -->
        @if($facilities->isNotEmpty())
            <div class="pt-4 border-t border-white/10">
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-10">
                    <div>
                        <span class="text-xs uppercase tracking-widest text-[#8AB9E8] font-semibold mb-2 block font-mono">Infrastruktur Kreatif</span>
                        <h2 class="text-2xl sm:text-3xl font-black text-white">Fasilitas & Studio</h2>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('facilities.index') }}" class="text-xs font-bold uppercase tracking-widest text-[#F5E5D9] hover:text-white transition-colors">
                            Lihat Semua Fasilitas &rarr;
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($facilities as $facility)
                        <div class="border border-white/10 p-6 bg-white/[0.03]">
                            <h3 class="text-lg font-bold text-white mb-2">{{ $facility->name }}</h3>
                            <p class="text-xs text-slate-300 leading-relaxed line-clamp-3">
                                {{ $facility->description ?: \Illuminate\Support\Str::limit($facility->content, 120) }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
