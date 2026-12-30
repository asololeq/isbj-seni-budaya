@extends('layouts.app', ['title' => 'Detail Pengumuman — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <a href="{{ route('announcements.index') }}" class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono hover:underline inline-block">&larr; Kembali ke Daftar Pengumuman</a>
        <div class="flex items-center space-x-4 text-xs font-mono text-slate-300">
            <span class="bg-white/10 text-white px-2.5 py-1">PMB 2026</span>
            <span>•</span>
            <span>02 Januari 2026</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight">
            Penerimaan Mahasiswa Baru Jalur Prestasi Seni 2026 Resmi Dibuka
        </h1>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="prose prose-slate max-w-none space-y-6 text-slate-700 leading-relaxed text-sm sm:text-base">
            <p class="font-semibold text-lg text-[#142744]">
                Institut Seni dan Budaya Juwuu (JUWUU.) membuka kesempatan bagi calon mahasiswa berprestasi di bidang seni rupa, desain, kriya, media baru, dan seni pertunjukan untuk bergabung pada Tahun Akademik 2026/2027.
            </p>
            <h3 class="text-xl font-bold text-[#142744] pt-4">Persyaratan Pendaftaran:</h3>
            <ul class="list-disc pl-5 space-y-2">
                <li>Portofolio karya seni asli atau dokumentasi pergelaran/pameran (minimal 5 karya terpilih).</li>
                <li>Ijazah / Surat Keterangan Lulus SMA/SMK/Sederajat.</li>
                <li>Surat rekomendasi dari guru seni atau kurator/perupa pembimbing.</li>
                <li>Mengisi formulir pendaftaran online melalui portal resmi JUWUU.</li>
            </ul>
            <h3 class="text-xl font-bold text-[#142744] pt-4">Jadwal Penting:</h3>
            <ul class="list-disc pl-5 space-y-2">
                <li>Pendaftaran Online: 2 Januari – 28 Februari 2026</li>
                <li>Ujian Portofolio & Wawancara: 5 – 10 Maret 2026</li>
                <li>Pengumuman Hasil Seleksi: 15 Maret 2026</li>
            </ul>
        </div>

        <div class="pt-8 border-t border-slate-200 flex items-center justify-between">
            <a href="{{ route('announcements.index') }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#8AB9E8] transition-colors">
                &larr; Pengumuman Lainnya
            </a>
            <a href="{{ route('contact') }}" class="px-6 py-3 bg-[#142744] text-white text-xs font-bold uppercase tracking-widest hover:bg-[#8AB9E8] transition-colors">
                Hubungi Panitia PMB
            </a>
        </div>
    </div>
</section>
@endsection
