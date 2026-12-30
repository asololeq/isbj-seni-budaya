@extends('layouts.app', ['title' => 'Detail Karya — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('artworks.index') }}" class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono hover:underline inline-block mb-6">&larr; Kembali ke Galeri</a>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            <div class="aspect-[4/3] bg-slate-800 border border-white/20 flex items-center justify-center text-slate-500 font-mono text-xs">
                [Visual Gambar Karya Resolusi Tinggi]
            </div>
            <div class="space-y-6">
                <div class="space-y-2">
                    <span class="text-xs font-mono uppercase tracking-widest text-[#8AB9E8] bg-white/10 px-3 py-1 inline-block">Seni Rupa Murni</span>
                    <h1 class="text-4xl sm:text-5xl font-black tracking-tight leading-tight">Elegi Ruang Kosong</h1>
                    <p class="text-xl text-[#F5E5D9] italic font-serif">Oleh: Dian Sastrawan, 2026</p>
                </div>
                <p class="text-slate-300 text-sm leading-relaxed">
                    Eksplorasi mendalam mengenai bentuk dan memori kultural melalui pendekatan kontemporer. Karya ini berusaha menangkap esensi dari ketiadaan ruang sebagai sebuah entitas fisik yang memiliki bobot emosional.
                </p>
                <div class="pt-6 border-t border-white/10 space-y-4">
                    <div class="flex justify-between text-xs font-mono border-b border-white/5 pb-2">
                        <span class="text-slate-400">Medium</span>
                        <span>Mixed Media di atas Kanvas</span>
                    </div>
                    <div class="flex justify-between text-xs font-mono border-b border-white/5 pb-2">
                        <span class="text-slate-400">Dimensi</span>
                        <span>150 x 200 cm</span>
                    </div>
                    <div class="flex justify-between text-xs font-mono">
                        <span class="text-slate-400">Status</span>
                        <span class="text-[#8AB9E8]">Tersedia untuk Koleksi Institusi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
