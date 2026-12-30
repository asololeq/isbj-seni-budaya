@extends('layouts.app', ['title' => 'Agenda Pameran — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Agenda & Pergelaran</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Agenda Pameran</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Jadwal kegiatan pameran seni rupa, pergelaran teater, dan presentasi karya akhir mahasiswa JUWUU. baik yang sedang berlangsung maupun mendatang.
        </p>
    </div>
</section>

<section class="py-24 bg-white" x-data="{ tab: 'mendatang' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Tabs -->
        <div class="flex items-center space-x-6 mb-16 pb-8 border-b border-slate-200">
            <button @click="tab = 'mendatang'" :class="tab === 'mendatang' ? 'text-[#142744] font-black border-b-2 border-[#142744]' : 'text-slate-400 hover:text-[#142744]'" class="text-xs font-mono uppercase tracking-widest pb-2 transition-all">Mendatang</button>
            <button @click="tab = 'berlangsung'" :class="tab === 'berlangsung' ? 'text-[#142744] font-black border-b-2 border-[#142744]' : 'text-slate-400 hover:text-[#142744]'" class="text-xs font-mono uppercase tracking-widest pb-2 transition-all">Sedang Berlangsung</button>
            <button @click="tab = 'selesai'" :class="tab === 'selesai' ? 'text-[#142744] font-black border-b-2 border-[#142744]' : 'text-slate-400 hover:text-[#142744]'" class="text-xs font-mono uppercase tracking-widest pb-2 transition-all">Selesai</button>
        </div>

        <div class="space-y-8">
            @foreach([
                ['title' => 'Biennale Seni Kontemporer Juwuu 2026', 'date' => '15 - 30 Maret 2026', 'location' => 'Galeri Utama JUWUU', 'status' => 'mendatang', 'slug' => 'biennale-seni-kontemporer-juwuu-2026'],
                ['title' => 'Eksperimen Ruang: Kolektif Seniman Muda', 'date' => '01 - 10 Januari 2026', 'location' => 'Studio Pameran A', 'status' => 'berlangsung', 'slug' => 'eksperimen-ruang-kolektif'],
                ['title' => 'Retrospeksi Kriya Nusantara 2025', 'date' => '15 - 20 November 2025', 'location' => 'Galeri Utama JUWUU', 'status' => 'selesai', 'slug' => 'retrospeksi-kriya-nusantara-2025']
            ] as $exh)
                <div x-show="tab === '{{ $exh['status'] }}'" class="border border-slate-200 p-8 hover:border-[#142744] transition-colors bg-[#F8FAFC] flex flex-col md:flex-row md:items-center justify-between">
                    <div class="space-y-2">
                        <span class="text-[10px] font-mono uppercase tracking-widest text-[#142744] font-bold">{{ $exh['date'] }}</span>
                        <h3 class="text-2xl font-bold text-[#142744] hover:text-[#8AB9E8] transition-colors">
                            <a href="{{ route('exhibitions.show', $exh['slug']) }}">{{ $exh['title'] }}</a>
                        </h3>
                        <p class="text-xs text-slate-500 font-mono italic">{{ $exh['location'] }}</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('exhibitions.show', $exh['slug']) }}" class="inline-flex items-center text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#8AB9E8] transition-colors">
                            Lihat Info Lengkap &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
