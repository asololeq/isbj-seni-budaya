@extends('layouts.app', ['title' => 'Galeri Karya — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Koleksi Kuratorial</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Galeri Karya</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Arsip karya seni rupa, instalasi, media baru, desain, dan kriya ciptaan civitas akademika JUWUU.
        </p>
    </div>
</section>

<section class="py-24 bg-white" x-data="{ activeCategory: 'semua', expandedArtwork: null }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Filter Kategori -->
        <div class="flex flex-wrap items-center gap-3 mb-16 pb-8 border-b border-slate-200">
            <span class="text-xs font-mono uppercase tracking-widest text-slate-400 mr-4">Filter Kategori:</span>
            <button @click="activeCategory = 'semua'" :class="activeCategory === 'semua' ? 'bg-[#142744] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-4 py-2 text-xs font-mono uppercase tracking-wider transition-colors">
                Semua Karya
            </button>
            <button @click="activeCategory = 'murni'" :class="activeCategory === 'murni' ? 'bg-[#142744] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-4 py-2 text-xs font-mono uppercase tracking-wider transition-colors">
                Seni Rupa Murni
            </button>
            <button @click="activeCategory = 'digital'" :class="activeCategory === 'digital' ? 'bg-[#142744] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-4 py-2 text-xs font-mono uppercase tracking-wider transition-colors">
                Media Baru & Digital
            </button>
            <button @click="activeCategory = 'kriya'" :class="activeCategory === 'kriya' ? 'bg-[#142744] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-4 py-2 text-xs font-mono uppercase tracking-wider transition-colors">
                Kriya & Desain
            </button>
        </div>

        <!-- Daftar Karya Grid dengan Komposisi Editorial -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach([
                ['id' => 1, 'title' => 'Elegi Ruang Kosong', 'creator' => 'Dian Sastrawan', 'category' => 'murni', 'categoryName' => 'Seni Rupa Murni', 'media' => 'Mixed Media di atas Kanvas', 'year' => '2026', 'slug' => 'elegi-ruang-kosong'],
                ['id' => 2, 'title' => 'Arsitektur Bunyi Silensa', 'creator' => 'Raka Pramudya', 'category' => 'digital', 'categoryName' => 'Media Baru & Digital', 'media' => 'Instalasi Sensor & Generative Sound', 'year' => '2026', 'slug' => 'arsitektur-bunyi-silensa'],
                ['id' => 3, 'title' => 'Kronik Kain & Cahaya', 'creator' => 'Maya Kirana', 'category' => 'kriya', 'categoryName' => 'Kriya & Desain', 'media' => 'Tenun Serat Alam & Serat Optik', 'year' => '2025', 'slug' => 'kronik-kain-cahaya'],
                ['id' => 4, 'title' => 'Topografi Memori Purba', 'creator' => 'Baskara Utama', 'category' => 'murni', 'categoryName' => 'Seni Rupa Murni', 'media' => 'Tanah Liat Terracotta & Besi', 'year' => '2025', 'slug' => 'topografi-memori-purba'],
                ['id' => 5, 'title' => 'Simulasi Utopia Digital', 'creator' => 'Nabila Rahmat', 'category' => 'digital', 'categoryName' => 'Media Baru & Digital', 'media' => 'Virtual Reality & 3D Spatial Audio', 'year' => '2026', 'slug' => 'simulasi-utopia-digital'],
                ['id' => 6, 'title' => 'Furnitur Parametrik Nusantara', 'creator' => 'Arya Kusuma', 'category' => 'kriya', 'categoryName' => 'Kriya & Desain', 'media' => 'Kayu Jati Parametrik & Kuningan', 'year' => '2025', 'slug' => 'furnitur-parametrik-nusantara']
            ] as $art)
                <div x-show="activeCategory === 'semua' || activeCategory === '{{ $art['category'] }}'" class="border border-slate-200 bg-[#F8FAFC] overflow-hidden group flex flex-col justify-between">
                    <div>
                        <div class="aspect-[4/3] bg-slate-200 relative overflow-hidden flex items-center justify-center">
                            <span class="text-xs font-mono uppercase tracking-widest text-slate-500">[ Visual Karya Artworks ]</span>
                            <div class="absolute top-4 left-4 bg-[#142744] text-white text-[10px] font-mono px-2.5 py-1 uppercase tracking-widest">
                                {{ $art['categoryName'] }}
                            </div>
                        </div>
                        <div class="p-6 space-y-3">
                            <div class="flex items-center justify-between text-xs text-slate-400 font-mono">
                                <span>{{ $art['year'] }}</span>
                                <span class="text-[#142744] font-bold">{{ $art['creator'] }}</span>
                            </div>
                            <h3 class="text-2xl font-bold text-[#142744] group-hover:text-[#8AB9E8] transition-colors">
                                {{ $art['title'] }}
                            </h3>
                            <p class="text-xs text-slate-500 font-mono">
                                Media: {{ $art['media'] }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-0 flex items-center justify-between border-t border-slate-200 mt-4">
                        <a href="{{ route('artworks.show', $art['slug']) }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#8AB9E8] transition-colors">
                            Halaman Detail &rarr;
                        </a>
                        <button @click="expandedArtwork = expandedArtwork === {{ $art['id'] }} ? null : {{ $art['id'] }}" class="text-xs font-mono text-slate-500 hover:text-[#142744]">
                            <span x-text="expandedArtwork === {{ $art['id'] }} ? 'Tutup' : 'Perluas View'"></span>
                        </button>
                    </div>

                    <!-- Expandable View Box (Only one can be expanded at a time) -->
                    <div x-show="expandedArtwork === {{ $art['id'] }}" x-transition class="bg-[#142744] text-white p-6 space-y-3 border-t border-white/10">
                        <span class="text-[10px] font-mono uppercase tracking-widest text-[#8AB9E8] block">Catatan Kurator Singkat</span>
                        <p class="text-xs text-slate-300 leading-relaxed">
                            Eksplorasi estetika mendalam pada "{{ $art['title'] }}" menggambarkan relasi antara bentuk material fisik dan kesadaran ruang masa kini.
                        </p>
                        <a href="{{ route('artworks.show', $art['slug']) }}" class="inline-block text-xs font-bold text-[#F5E5D9] hover:underline pt-2">Buka Halaman Lengkap Karya &rarr;</a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-16 flex justify-center">
            <nav class="flex items-center space-x-2 text-xs font-mono">
                <span class="px-4 py-2 bg-[#142744] text-white font-bold">1</span>
                <a href="#" class="px-4 py-2 border border-slate-200 text-slate-600 hover:border-[#142744]">2</a>
                <a href="#" class="px-4 py-2 border border-slate-200 text-slate-600 hover:border-[#142744]">Selanjutnya &rarr;</a>
            </nav>
        </div>
    </div>
</section>
@endsection
