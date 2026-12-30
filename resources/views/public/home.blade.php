@extends('layouts.app', ['title' => 'Beranda — Institut Seni dan Budaya Juwuu (JUWUU.)'])

@section('content')
<!-- Hero Section -->
<section class="relative bg-[#142744] text-white overflow-hidden py-24 lg:py-32">
    <!-- Abstract 3D Art Installation Effect Background -->
    <div class="absolute inset-0 opacity-20 pointer-events-none">
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-[#8AB9E8] blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] rounded-full bg-[#F5E5D9] blur-3xl"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-8">
                <span class="inline-block text-xs uppercase tracking-[0.3em] text-[#8AB9E8] bg-white/5 px-3 py-1 border border-white/10 font-mono">
                    Contemporary Art Institution • Est. 2026
                </span>
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black tracking-tight leading-[1.05]">
                    Masa Depan Seni, Budaya & <span class="text-[#F5E5D9] italic font-serif">Estetika</span> Digital.
                </h1>
                <p class="text-lg text-slate-300 max-w-2xl font-light leading-relaxed">
                    Institut Seni dan Budaya Juwuu (JUWUU.) mendefinisikan ulang batas penciptaan artistik melalui persimpangan antara tradisi leluhur dan eksperimen futuristik.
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
                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-[#8AB9E8] to-[#F5E5D9] opacity-30 blur-lg group-hover:opacity-50 transition duration-1000"></div>
                    <div class="relative bg-[#142744] border border-white/10 p-4 sm:p-6 overflow-hidden">
                        <div class="aspect-[4/5] bg-slate-800 relative overflow-hidden flex items-center justify-center">
                            <!-- Placeholder art installation image -->
                            <div class="absolute inset-0 bg-gradient-to-br from-[#142744] via-slate-900 to-[#142744] flex flex-col items-center justify-center p-8 text-center">
                                <span class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono mb-2">Karya Unggulan Bulan Ini</span>
                                <h3 class="text-2xl font-bold text-white mb-2">"Metamorfosis Digital Nusantara"</h3>
                                <p class="text-xs text-slate-400">Oleh Kumpulan Perupa Kontemporer JUWUU</p>
                            </div>
                        </div>
                        <div class="mt-4 flex items-center justify-between text-xs text-slate-400 font-mono">
                            <span>Media: Mixed Reality & Instalasi Bunyi</span>
                            <span>2026</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sambutan Institusi -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            <div class="lg:col-span-5 space-y-6">
                <span class="text-xs uppercase tracking-widest text-[#142744]/60 font-semibold font-mono">Pimpinan Institusi</span>
                <h2 class="text-3xl sm:text-4xl font-black text-[#142744] tracking-tight">
                    Sambutan Rektor Institut Seni dan Budaya Juwuu
                </h2>
                <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                    "JUWUU. hadir sebagai kawah candradimuka bagi para kreator masa depan. Kami percaya bahwa seni bukan sekadar ekspresi estetik, melainkan instrumen esensial untuk membaca peradaban dan membentuk masa depan kemanusiaan."
                </p>
                <div>
                    <h4 class="font-bold text-[#142744]">Prof. Dr. Ariswara Juwono, M.Sn.</h4>
                    <p class="text-xs text-slate-500 font-mono mt-1">Rektor JUWUU. Periode 2024-2029</p>
                </div>
            </div>
            <div class="lg:col-span-7 bg-[#F8FAFC] border border-slate-200 p-8 sm:p-12 relative">
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#DCEEFF] -z-0 opacity-50"></div>
                <div class="relative z-10 space-y-6">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#142744] font-mono block">Visi & Misi Utama</span>
                    <h3 class="text-2xl font-bold text-[#142744]">Pusat Keunggulan Seni & Budaya Global</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Menyelenggarakan pendidikan tinggi seni yang inovatif, berbasis riset kultural mendalam, serta responsif terhadap perkembangan teknologi dan estetika global kontemporer.
                    </p>
                    <a href="{{ route('profile') }}" class="inline-flex items-center text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#8AB9E8] transition-colors group pt-2">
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

<!-- Karya Pilihan (Featured Artworks with Expandable/Interactive view) -->
<section class="py-24 bg-[#F8FAFC] border-t border-slate-200" x-data="{ expandedId: null }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <x-section-heading 
            title="Karya Pilihan Kurator" 
            subtitle="Kurasi Seni Kontemporer" 
            actionText="Lihat Seluruh Galeri Karya" 
            actionUrl="{{ route('artworks.index') }}" 
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['id' => 1, 'title' => 'Elegi Ruang Kosong', 'creator' => 'Dian Sastrawan', 'category' => 'Seni Rupa Murni', 'year' => '2026', 'slug' => 'elegi-ruang-kosong'],
                ['id' => 2, 'title' => 'Arsitektur Bunyi Silensa', 'creator' => 'Raka Pramudya', 'category' => 'Seni Media Baru', 'year' => '2026', 'slug' => 'arsitektur-bunyi-silensa'],
                ['id' => 3, 'title' => 'Kronik Kain & Cahaya', 'creator' => 'Maya Kirana', 'category' => 'Desain & Kriya', 'year' => '2025', 'slug' => 'kronik-kain-cahaya']
            ] as $art)
                <div class="bg-white border border-slate-200 overflow-hidden group flex flex-col justify-between">
                    <div>
                        <div class="aspect-[4/3] bg-slate-100 relative overflow-hidden">
                            <div class="absolute inset-0 bg-[#142744]/10 group-hover:bg-[#142744]/0 transition-colors flex items-center justify-center">
                                <span class="text-xs uppercase tracking-widest font-mono text-[#142744] bg-white/90 px-3 py-1 shadow-sm">
                                    {{ $art['category'] }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between text-xs text-slate-400 font-mono mb-2">
                                <span>{{ $art['year'] }}</span>
                                <span>{{ $art['creator'] }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-[#142744] group-hover:text-[#8AB9E8] transition-colors mb-2">
                                {{ $art['title'] }}
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                Eksplorasi mendalam mengenai bentuk dan memori kultural melalui pendekatan kontemporer.
                            </p>
                        </div>
                    </div>
                    <div class="px-6 pb-6 pt-0 flex items-center justify-between border-t border-slate-100 mt-4">
                        <a href="{{ route('artworks.show', $art['slug']) }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#8AB9E8] transition-colors">
                            Detail Karya &rarr;
                        </a>
                        <button @click="expandedId = expandedId === {{ $art['id'] }} ? null : {{ $art['id'] }}" class="text-xs font-mono text-slate-400 hover:text-[#142744]">
                            <span x-text="expandedId === {{ $art['id'] }} ? 'Tutup' : 'Perluas View'"></span>
                        </button>
                    </div>

                    <!-- Expanded Info box -->
                    <div x-show="expandedId === {{ $art['id'] }}" x-transition class="bg-[#142744] text-white p-6 border-t border-white/10 space-y-3">
                        <h4 class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono">Catatan Kuratorial</h4>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Karya ini menampilkan narasi visual yang kuat dengan memadukan teknik tradisional dan medium digital modern.
                        </p>
                        <a href="{{ route('artworks.show', $art['slug']) }}" class="inline-block text-xs font-bold text-[#F5E5D9] hover:underline">Buka Halaman Penuh &rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Pameran Mendatang & Berita Terbaru -->
<section class="py-24 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            <!-- Pameran Mendatang -->
            <div class="lg:col-span-6 space-y-8">
                <x-section-heading 
                    title="Agenda Pameran" 
                    subtitle="Pameran & Pergelaran" 
                    actionText="Semua Pameran" 
                    actionUrl="{{ route('exhibitions.index') }}" 
                />

                <div class="space-y-6">
                    @foreach([
                        ['title' => 'Biennale Seni Kontemporer Juwuu 2026', 'date' => '15 - 30 Maret 2026', 'location' => 'Galeri Utama JUWUU', 'status' => 'Mendatang', 'slug' => 'biennale-seni-kontemporer-juwuu-2026'],
                        ['title' => 'Pameran Akhir Tahun Desain Kriya', 'date' => '10 - 25 Desember 2026', 'location' => 'Gedung Pusat Kesenian', 'status' => 'Mendatang', 'slug' => 'pameran-akhir-tahun-desain-kriya']
                    ] as $exh)
                        <div class="border border-slate-200 p-6 hover:border-[#142744] transition-colors group">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-[10px] uppercase tracking-widest bg-[#DCEEFF] text-[#142744] px-2.5 py-1 font-mono font-bold">
                                    {{ $exh['status'] }}
                                </span>
                                <span class="text-xs text-slate-500 font-mono">{{ $exh['date'] }}</span>
                            </div>
                            <h3 class="text-xl font-bold text-[#142744] group-hover:text-[#8AB9E8] transition-colors mb-2">
                                <a href="{{ route('exhibitions.show', $exh['slug']) }}">{{ $exh['title'] }}</a>
                            </h3>
                            <p class="text-xs text-slate-500 font-mono flex items-center">
                                <svg class="w-4 h-4 mr-1 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                {{ $exh['location'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Berita & Pengumuman -->
            <div class="lg:col-span-6 space-y-8">
                <x-section-heading 
                    title="Berita & Pengumuman" 
                    subtitle="Warta Institusi" 
                    actionText="Semua Berita" 
                    actionUrl="{{ route('news.index') }}" 
                />

                <div class="space-y-6">
                    @foreach([
                        ['title' => 'Penerimaan Mahasiswa Baru Jalur Prestasi Seni 2026 Resmi Dibuka', 'date' => '02 Januari 2026', 'category' => 'Pengumuman', 'slug' => 'penerimaan-mahasiswa-baru-2026'],
                        ['title' => 'Mahasiswa JUWUU Raih Penghargaan Internasional di Triennale Tokyo', 'date' => '28 Desember 2025', 'category' => 'Berita', 'slug' => 'mahasiswa-juwuu-raih-penghargaan-internasional']
                    ] as $news)
                        <div class="border-b border-slate-200 pb-6 group">
                            <div class="flex items-center space-x-4 mb-2 text-xs font-mono text-slate-400">
                                <span class="text-[#142744] font-bold">{{ $news['category'] }}</span>
                                <span>•</span>
                                <span>{{ $news['date'] }}</span>
                            </div>
                            <h3 class="text-lg font-bold text-[#142744] group-hover:text-[#8AB9E8] transition-colors">
                                <a href="{{ route('news.show', $news['slug']) }}">{{ $news['title'] }}</a>
                            </h3>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Studi & Fasilitas Highlights -->
<section class="py-24 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 pb-6 border-b border-white/10">
            <div>
                <span class="text-xs uppercase tracking-widest text-[#8AB9E8] font-semibold mb-2 block font-mono">Pendidikan Tinggi Seni</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white">Program Studi Unggulan</h2>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="{{ route('study-programs.index') }}" class="text-xs font-bold uppercase tracking-widest text-[#F5E5D9] hover:text-white transition-colors">
                    Lihat Semua Program Studi &rarr;
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['name' => 'Seni Rupa Murni', 'degree' => 'Sarjana (S1)', 'desc' => 'Eksplorasi mendalam praktik lukis, patung, grafis, dan seni instalasi kontemporer.', 'slug' => 'seni-rupa-murni'],
                ['name' => 'Desain Komunikasi Visual', 'degree' => 'Sarjana (S1)', 'desc' => 'Perancangan media visual, interaktif, dan narasi digital masa depan.', 'slug' => 'desain-komunikasi-visual'],
                ['name' => 'Seni Pertunjukan', 'degree' => 'Sarjana (S1)', 'desc' => 'Teater, tari, dan seni pertunjukan eksperimental lintas disiplin.', 'slug' => 'seni-pertunjukan']
            ] as $prodi)
                <div class="bg-white/5 border border-white/10 p-8 hover:border-[#8AB9E8] transition-all group">
                    <span class="text-[10px] font-mono uppercase tracking-widest text-[#8AB9E8] block mb-2">{{ $prodi['degree'] }}</span>
                    <h3 class="text-2xl font-bold text-white mb-4 group-hover:text-[#F5E5D9] transition-colors">{{ $prodi['name'] }}</h3>
                    <p class="text-xs text-slate-300 leading-relaxed mb-6">{{ $prodi['desc'] }}</p>
                    <a href="{{ route('study-programs.show', $prodi['slug']) }}" class="text-xs font-bold uppercase tracking-widest text-[#F5E5D9] hover:underline">
                        Informasi Kurikulum &rarr;
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
