@extends('layouts.app', ['title' => 'Detail Berita — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <a href="{{ route('news.index') }}" class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono hover:underline inline-block">&larr; Kembali ke Daftar Berita</a>
        <div class="flex items-center space-x-4 text-xs font-mono text-slate-300">
            <span class="bg-white/10 text-white px-2.5 py-1">Prestasi</span>
            <span>•</span>
            <span>28 Desember 2025</span>
            <span>•</span>
            <span>Oleh Tim Redaksi JUWUU.</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight">
            Mahasiswa JUWUU Raih Penghargaan Internasional di Triennale Tokyo
        </h1>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="aspect-[16/9] bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 font-mono text-xs">
            [Dokumentasi Foto Penganugerahan Triennale Tokyo 2025]
        </div>

        <div class="prose prose-slate max-w-none space-y-6 text-slate-700 leading-relaxed text-sm sm:text-base">
            <p class="font-semibold text-lg text-[#142744]">
                Karya instalasi interaktif berjudul "Echoes of Silence" karya mahasiswa Program Studi Seni Media Baru JUWUU berhasil memukau dewan juri internasional dan meraih Gold Award.
            </p>
            <p>
                TOKYO — Ajang bergengsi Triennale Seni Kontemporer Tokyo 2025 kembali mencatatkan nama perupa muda asal Indonesia. Delegasi dari Institut Seni dan Budaya Juwuu (JUWUU.) sukses mengungguli ratusan peserta dari berbagai universitas seni terkemuka di seluruh dunia.
            </p>
            <p>
                Karya tersebut memadukan sensor bunyi lingkungan dengan proyeksi visual generatif yang merespons kehadiran penonton secara real-time. Pendekatan ini dinilai sangat segar, filosofis, dan merefleksikan keresahan ekologis kontemporer.
            </p>
            <p>
                Rektor JUWUU., Prof. Dr. Ariswara Juwono, M.Sn., menyampaikan apresiasi tinggi atas pencapaian gemilang ini. "Ini membuktikan bahwa ekosistem riset seni di JUWUU. telah berada di jalur yang tepat untuk bersaing di kancah global," ujarnya.
            </p>
        </div>

        <div class="pt-8 border-t border-slate-200 flex items-center justify-between">
            <a href="{{ route('news.index') }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#8AB9E8] transition-colors">
                &larr; Berita Lainnya
            </a>
            <div class="text-xs text-slate-400 font-mono">
                Bagikan: JUWUU. News Room
            </div>
        </div>
    </div>
</section>
@endsection
