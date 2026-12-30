@extends('layouts.app', ['title' => 'Fasilitas Kampus — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Infrastruktur Kampus</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Fasilitas & Studio</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Fasilitas studio mandiri, laboratorium digital, galeri pameran, dan ruang eksperimen artistik berstandar internasional untuk mendukung kreativitas mahasiswa.
        </p>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['name' => 'Galeri Utama JUWUU.', 'desc' => 'Ruang pameran seluas 1.200 m² dengan tata cahaya museum dan sistem akustik mutakhir.', 'category' => 'Pameran'],
                ['name' => 'Studio Fabrikasi Digital & 3D', 'desc' => 'Dilengkapi mesin CNC, 3D printer skala besar, dan perangkat laser cutting untuk eksperimen material.', 'category' => 'Laboratorium'],
                ['name' => 'Laboratorium Seni Media Baru', 'desc' => 'Fasilitas VR/AR, motion capture, dan workstation rendering grafis berkinerja tinggi.', 'category' => 'Digital'],
                ['name' => 'Teater Blackbox Pertunjukan', 'desc' => 'Panggung eksperimental fleksibel dengan sistem tata suara dan pencahayaan panggung canggih.', 'category' => 'Pertunjukan'],
                ['name' => 'Perpustakaan Arsip Seni & Budaya', 'desc' => 'Koleksi 50.000+ buku referensi seni, jurnal internasional, dan arsip langka nusantara.', 'category' => 'Pusat Riset'],
                ['name' => 'Studio Keramik & Logam', 'desc' => 'Kiln pembakaran suhu tinggi, peralatan tempa logam, dan ruang cetak patung profesional.', 'category' => 'Studio Kriya']
            ] as $fac)
                <div class="border border-slate-200 p-8 bg-[#F8FAFC] flex flex-col justify-between hover:border-[#142744] transition-colors">
                    <div>
                        <span class="text-[10px] font-mono uppercase tracking-widest text-[#142744] bg-[#DCEEFF] px-2.5 py-1 inline-block mb-4 font-bold">
                            {{ $fac['category'] }}
                        </span>
                        <h3 class="text-2xl font-bold text-[#142744] mb-3">{{ $fac['name'] }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $fac['desc'] }}</p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-slate-200 text-xs text-slate-400 font-mono">
                        Akses Mahasiswa Aktif 24/7
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
