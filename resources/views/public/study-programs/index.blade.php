@extends('layouts.app', ['title' => 'Program Studi — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Akademik</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Program Studi</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Pilihan program studi sarjana di bidang seni rupa, desain, kriya, media baru, dan seni pertunjukan yang dirancang untuk membentuk kreator profesional masa depan.
        </p>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['name' => 'Seni Rupa Murni', 'degree' => 'Sarjana (S1)', 'slug' => 'seni-rupa-murni', 'desc' => 'Fokus pada eksplorasi medium lukis, patung, grafis, dan instalasi kontemporer dengan penekanan pada pemikiran kritis.', 'credits' => '144 SKS'],
                ['name' => 'Desain Komunikasi Visual', 'degree' => 'Sarjana (S1)', 'slug' => 'desain-komunikasi-visual', 'desc' => 'Perancangan komunikasi visual, media interaktif, desain identitas, dan penceritaan digital.', 'credits' => '144 SKS'],
                ['name' => 'Seni Pertunjukan', 'degree' => 'Sarjana (S1)', 'slug' => 'seni-pertunjukan', 'desc' => 'Eksplorasi teater, tari, seni pertunjukan eksperimental, dan dramaturgi kontemporer.', 'credits' => '144 SKS'],
                ['name' => 'Kriya & Desain Produk', 'degree' => 'Sarjana (S1)', 'slug' => 'kriya-desain-produk', 'desc' => 'Pengembangan material tradisional nusantara dengan teknik fabrikasi modern dan berkelanjutan.', 'credits' => '144 SKS'],
                ['name' => 'Seni Media Baru & Animasi', 'degree' => 'Sarjana (S1)', 'slug' => 'seni-media-baru-animasi', 'desc' => 'Seni berbasis komputer, animasi 3D, virtual reality (VR), dan instalasi multimedia interaktif.', 'credits' => '144 SKS'],
                ['name' => 'Kajian Seni & Kuratorial', 'degree' => 'Sarjana (S1)', 'slug' => 'kajian-seni-kuratorial', 'desc' => 'Pendidikan teori seni, kritisisme, manajemen galeri, dan kurasi pameran seni rupa.', 'credits' => '144 SKS']
            ] as $prodi)
                <div class="border border-slate-200 p-8 flex flex-col justify-between hover:border-[#142744] transition-colors group bg-[#F8FAFC]">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-[10px] font-mono uppercase tracking-widest bg-[#142744] text-white px-2.5 py-1">
                                {{ $prodi['degree'] }}
                            </span>
                            <span class="text-xs text-slate-500 font-mono">{{ $prodi['credits'] }}</span>
                        </div>
                        <h3 class="text-2xl font-bold text-[#142744] mb-3 group-hover:text-[#8AB9E8] transition-colors">
                            {{ $prodi['name'] }}
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed mb-6">
                            {{ $prodi['desc'] }}
                        </p>
                    </div>
                    <div>
                        <a href="{{ route('study-programs.show', $prodi['slug']) }}" class="inline-flex items-center text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#8AB9E8] transition-colors group">
                            Lihat Kurikulum & Detail
                            <svg class="ml-2 w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
