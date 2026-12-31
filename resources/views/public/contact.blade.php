@extends('layouts.app', ['title' => 'Kontak Institusi — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Korespondensi Resmi</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Kontak Institusi</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Informasi alamat kampus, saluran korespondensi elektronik, serta unit layanan resmi Institut Seni dan Budaya Juwuu (ISBJ / JUWUU.).
        </p>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Informasi Alamat & Jam Layanan -->
            <div class="lg:col-span-5 space-y-8">
                <div class="bg-[#DCEEFF]/50 border border-[#C5C6CE] p-8 space-y-4">
                    <span class="text-xs font-mono uppercase tracking-widest text-[#30628C] block font-bold">Kampus Utama</span>
                    <h2 class="text-2xl font-bold text-[#142744]">Institut Seni dan Budaya Juwuu</h2>
                    <p class="text-slate-700 text-sm leading-relaxed">
                        Jl. Seniman Raya No. 42, Kompleks Kesenian Kontemporer, Kota Juwuu, Indonesia 55221.
                    </p>
                    <div class="pt-4 border-t border-[#142744]/15 space-y-2 font-mono text-xs text-[#142744]">
                        <p>Telepon: <a href="tel:+622155558988" class="font-bold hover:text-[#30628C] underline">(021) 555-JUWUU</a></p>
                        <p>Email Utama: <a href="mailto:info@juwuu.ac.id" class="font-bold hover:text-[#30628C] underline">info@juwuu.ac.id</a></p>
                    </div>
                </div>

                <div class="border border-slate-200 p-8 space-y-4 bg-[#F8FAFC]">
                    <span class="text-xs font-mono uppercase tracking-widest text-[#30628C] block font-bold">Waktu Operasional</span>
                    <ul class="divide-y divide-slate-200 text-xs space-y-3">
                        <li class="pt-2 first:pt-0 flex justify-between">
                            <span class="text-slate-600">Layanan Administrasi & Akademik</span>
                            <span class="font-mono font-semibold text-[#142744]">Senin &ndash; Jumat, 08.00 &ndash; 16.00</span>
                        </li>
                        <li class="pt-3 flex justify-between">
                            <span class="text-slate-600">Kunjungan Publik Galeri Utama</span>
                            <span class="font-mono font-semibold text-[#142744]">Selasa &ndash; Minggu, 10.00 &ndash; 18.00</span>
                        </li>
                        <li class="pt-3 flex justify-between">
                            <span class="text-slate-600">Perpustakaan & Arsip Seni</span>
                            <span class="font-mono font-semibold text-[#142744]">Senin &ndash; Sabtu, 09.00 &ndash; 17.00</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Direktori Unit Korespondensi -->
            <div class="lg:col-span-7 space-y-6">
                <div class="border-b border-slate-200 pb-4">
                    <span class="text-xs font-mono uppercase tracking-widest text-[#30628C] block mb-1">Saluran Langsung</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#142744]">Direktori Layanan & Unit Kerja</h2>
                </div>

                <div class="divide-y divide-slate-200 border border-slate-200 bg-white">
                    <div class="p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <span class="text-[11px] font-mono uppercase tracking-widest text-[#30628C]">Akademik & Kemahasiswaan</span>
                            <h3 class="text-lg font-bold text-[#142744]">Sekretariat Akademik & Program Studi</h3>
                            <p class="text-xs text-slate-600">Pertanyaan mengenai kurikulum, kalender akademik, dan informasi program studi.</p>
                        </div>
                        <a href="mailto:akademik@juwuu.ac.id" class="shrink-0 inline-flex items-center justify-center px-4 py-2.5 bg-[#142744] text-white text-xs font-mono hover:bg-[#30628C] transition-colors">
                            akademik@juwuu.ac.id
                        </a>
                    </div>

                    <div class="p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <span class="text-[11px] font-mono uppercase tracking-widest text-[#30628C]">Galeri & Pergelaran</span>
                            <h3 class="text-lg font-bold text-[#142744]">Unit Kuratorial & Agenda Pameran</h3>
                            <p class="text-xs text-slate-600">Pengajuan kerja sama pameran, kunjungan kuratorial, dan arsip karya seni.</p>
                        </div>
                        <a href="mailto:kuratorial@juwuu.ac.id" class="shrink-0 inline-flex items-center justify-center px-4 py-2.5 bg-[#142744] text-white text-xs font-mono hover:bg-[#30628C] transition-colors">
                            kuratorial@juwuu.ac.id
                        </a>
                    </div>

                    <div class="p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <span class="text-[11px] font-mono uppercase tracking-widest text-[#30628C]">Publikasi & Mitra</span>
                            <h3 class="text-lg font-bold text-[#142744]">Hubungan Masyarakat & Kemitraan Institusi</h3>
                            <p class="text-xs text-slate-600">Liputan media, publikasi resmi, dan kolaborasi riset kebudayaan.</p>
                        </div>
                        <a href="mailto:humas@juwuu.ac.id" class="shrink-0 inline-flex items-center justify-center px-4 py-2.5 bg-[#142744] text-white text-xs font-mono hover:bg-[#30628C] transition-colors">
                            humas@juwuu.ac.id
                        </a>
                    </div>
                </div>

                <div class="bg-[#F5E5D9]/70 border border-[#C5C6CE] p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#142744]">Ingin melihat kegiatan kampus terkini?</h3>
                        <p class="text-xs text-[#4F453C] mt-0.5">Telusuri agenda pameran seni dan pengumuman resmi terbaru JUWUU.</p>
                    </div>
                    <div class="flex flex-wrap gap-3 shrink-0">
                        <a href="{{ route('exhibitions.index') }}" class="px-4 py-2 bg-[#142744] text-white text-xs font-bold uppercase tracking-wider hover:bg-[#30628C] transition-colors">
                            Agenda Pameran
                        </a>
                        <a href="{{ route('announcements.index') }}" class="px-4 py-2 border border-[#142744] text-[#142744] text-xs font-bold uppercase tracking-wider hover:bg-white transition-colors">
                            Pengumuman
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
