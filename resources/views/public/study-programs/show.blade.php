@extends('layouts.app', ['title' => 'Detail Program Studi — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-4">
            <a href="{{ route('study-programs.index') }}" class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono hover:underline inline-block">&larr; Kembali ke Daftar Program Studi</a>
            <span class="text-xs uppercase tracking-[0.3em] bg-white/10 text-white px-3 py-1 font-mono inline-block">Program Sarjana (S1)</span>
            <h1 class="text-4xl sm:text-6xl font-black tracking-tight">Seni Rupa Murni</h1>
            <p class="text-slate-300 max-w-2xl text-sm sm:text-base leading-relaxed">
                Menghasilkan perupa profesional yang memiliki ketajaman konseptual, kemahiran teknis, serta kepekaan terhadap diskursus seni rupa global kontemporer.
            </p>
        </div>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            <div class="lg:col-span-8 space-y-12">
                <div class="space-y-6">
                    <h2 class="text-3xl font-black text-[#142744]">Deskripsi Program Studi</h2>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                        Program Studi Seni Rupa Murni JUWUU. memberikan kebebasan eksplorasi eksperimental dalam medium lukis, patung, grafis, keramik, dan instalasi campuran. Mahasiswa dibimbing oleh para perupa senior dan kurator nasional serta internasional.
                    </p>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                        Kurikulum dirancang berbasis studio mandiri, di mana setiap mahasiswa didorong untuk menemukan bahasa visual personal serta ketajaman analisis filosofis karya seni.
                    </p>
                </div>

                <div class="space-y-6 pt-8 border-t border-slate-200">
                    <h2 class="text-2xl font-bold text-[#142744]">Kompetensi Lulusan</h2>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-slate-700">
                        <li class="bg-[#F8FAFC] border border-slate-200 p-4 font-mono">01. Perupa / Seniman Mandiri Profesional</li>
                        <li class="bg-[#F8FAFC] border border-slate-200 p-4 font-mono">02. Kurator & Penulis Seni Independen</li>
                        <li class="bg-[#F8FAFC] border border-slate-200 p-4 font-mono">03. Konservator Karya Seni & Galeri</li>
                        <li class="bg-[#F8FAFC] border border-slate-200 p-4 font-mono">04. Pengajar & Peneliti Kultural</li>
                    </ul>
                </div>

                <div class="space-y-6 pt-8 border-t border-slate-200">
                    <h2 class="text-2xl font-bold text-[#142744]">Mata Kuliah Inti Unggulan</h2>
                    <div class="space-y-3">
                        @foreach(['Estetika Kontemporer & Filsafat Seni', 'Metodologi Penciptaan Karya Studio', 'Teknik Lanjutan Lukis & Patung Multi-Medium', 'Kritik Seni & Penulisan Kuratorial', 'Manajemen Pameran & Karir Profesional'] as $mk)
                            <div class="border border-slate-200 p-4 flex items-center justify-between text-xs">
                                <span class="font-bold text-[#142744]">{{ $mk }}</span>
                                <span class="font-mono text-slate-400">4 SKS</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-8">
                <div class="bg-[#F8FAFC] border border-slate-200 p-8 space-y-6">
                    <h3 class="text-xs font-mono uppercase tracking-widest text-[#142744] font-bold">Informasi Akademik</h3>
                    <ul class="space-y-4 text-xs">
                        <li class="border-b border-slate-200 pb-3 flex justify-between">
                            <span class="text-slate-500">Beban Studi</span>
                            <span class="font-bold text-[#142744] font-mono">144 SKS</span>
                        </li>
                        <li class="border-b border-slate-200 pb-3 flex justify-between">
                            <span class="text-slate-500">Masa Tempuh</span>
                            <span class="font-bold text-[#142744] font-mono">8 Semester (4 Tahun)</span>
                        </li>
                        <li class="border-b border-slate-200 pb-3 flex justify-between">
                            <span class="text-slate-500">Gelar Akademik</span>
                            <span class="font-bold text-[#142744] font-mono">S.Sn. (Sarjana Seni)</span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-slate-500">Akreditasi</span>
                            <span class="font-bold text-[#142744] font-mono">Unggul (BAN-PT)</span>
                        </li>
                    </ul>
                    <a href="{{ route('contact') }}" class="block w-full text-center py-3 bg-[#142744] text-white text-xs font-bold uppercase tracking-widest hover:bg-[#8AB9E8] transition-colors">
                        Hubungi Pendaftaran
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
