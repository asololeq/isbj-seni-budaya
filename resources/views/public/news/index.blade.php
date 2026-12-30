@extends('layouts.app', ['title' => 'Berita & Warta — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Warta & Publikasi</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Berita Terbaru</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Informasi kegiatan akademik, pencapaian mahasiswa, riset seni, serta warta terkini dari civitas akademika JUWUU.
        </p>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['title' => 'Mahasiswa JUWUU Raih Penghargaan Internasional di Triennale Tokyo', 'date' => '28 Desember 2025', 'category' => 'Prestasi', 'slug' => 'mahasiswa-juwuu-raih-penghargaan-internasional', 'excerpt' => 'Karya instalasi interaktif mahasiswa Program Studi Seni Media Baru berhasil memukau dewan juri internasional.'],
                ['title' => 'Simposium Seni Kontemporer Nusantara Hadirkan Kurator Dunia', 'date' => '15 Desember 2025', 'category' => 'Akademik', 'slug' => 'simposium-seni-kontemporer-nusantara', 'excerpt' => 'Diskusi mendalam mengenai masa depan estetika pasca-digital dan pelestarian arsip kultural.'],
                ['title' => 'Kolaborasi Riset Kriya Tradisional dan Fabrikasi Digital', 'date' => '02 Desember 2025', 'category' => 'Riset', 'slug' => 'kolaborasi-riset-kriya-tradisional', 'excerpt' => 'Mengawinkan teknik tenun tradisional dengan teknologi komputasi parametrik modern.']
            ] as $news)
                <div class="border border-slate-200 p-6 flex flex-col justify-between group hover:border-[#142744] transition-colors bg-[#F8FAFC]">
                    <div>
                        <div class="flex items-center justify-between mb-3 text-xs font-mono">
                            <span class="text-[#142744] font-bold uppercase tracking-wider">{{ $news['category'] }}</span>
                            <span class="text-slate-400">{{ $news['date'] }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-[#142744] group-hover:text-[#8AB9E8] transition-colors mb-3">
                            <a href="{{ route('news.show', $news['slug']) }}">{{ $news['title'] }}</a>
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed mb-6">
                            {{ $news['excerpt'] }}
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('news.show', $news['slug']) }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#8AB9E8] transition-colors">
                            Baca Selengkapnya &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination simulation -->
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
