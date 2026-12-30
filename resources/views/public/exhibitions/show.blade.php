@extends('layouts.app', ['title' => 'Detail Pameran — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <a href="{{ route('exhibitions.index') }}" class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono hover:underline inline-block">&larr; Kembali ke Agenda</a>
        <div class="flex items-center space-x-4 text-xs font-mono text-slate-300">
            <span class="bg-[#F5E5D9] text-[#142744] px-2.5 py-1 font-bold">MENDATANG</span>
            <span>•</span>
            <span>15 - 30 Maret 2026</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight">
            Biennale Seni Kontemporer Juwuu 2026
        </h1>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="aspect-[16/9] bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-400 font-mono text-xs">
            [Poster Utama Pameran]
        </div>

        <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed text-sm sm:text-base">
            <p class="font-bold text-xl text-[#142744]">
                Sebuah perhelatan seni dua tahunan yang mempertemukan pemikiran kuratorial paling mutakhir dengan praktik artistik para seniman muda dari berbagai disiplin di seluruh nusantara.
            </p>
            <p>
                Biennale Juwuu 2026 mengambil tajuk "Sintesis Kultural: Menembus Batas Digital", yang berfokus pada bagaimana identitas budaya nusantara tetap relevan di tengah percepatan disrupsi teknologi. Pameran ini akan menampilkan karya-karya hasil residensi seniman dalam tiga bulan terakhir.
            </p>
            <h3 class="text-xl font-bold text-[#142744] pt-4">Lokasi & Informasi:</h3>
            <p>
                <strong>Tempat:</strong> Galeri Utama & Ruang Pameran Terbuka JUWUU.<br>
                <strong>Kurator:</strong> Dr. Ariswara Juwono & Tim Kuratorial Independen<br>
                <strong>Jam Kunjungan:</strong> Setiap hari, 10.00 - 18.00 WIB (Gratis untuk publik)
            </p>
        </div>

        <div class="pt-8 border-t border-slate-200 flex items-center justify-between">
            <a href="{{ route('exhibitions.index') }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#8AB9E8] transition-colors">
                &larr; Kembali ke Agenda
            </a>
            <a href="{{ route('contact') }}" class="px-6 py-3 bg-[#142744] text-white text-xs font-bold uppercase tracking-widest hover:bg-[#8AB9E8] transition-colors">
                Hubungi Pengelola Pameran
            </a>
        </div>
    </div>
</section>
@endsection
