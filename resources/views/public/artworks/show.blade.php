@extends('layouts.app', ['title' => $artwork->title . ' — Galeri Karya JUWUU.'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('artworks.index') }}" class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono hover:underline inline-block mb-8">&larr; Kembali ke Galeri Karya</a>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-7 bg-slate-900 border border-white/20 overflow-hidden">
                @if($artwork->image_url)
                    <img src="{{ $artwork->image_url }}" alt="{{ $artwork->title }}" class="w-full h-auto max-h-[640px] object-contain mx-auto">
                @else
                    <div class="aspect-[4/3] flex items-center justify-center text-slate-400 font-mono text-xs">Visual Karya</div>
                @endif
            </div>

            <div class="lg:col-span-5 space-y-6">
                <div class="space-y-2">
                    <span class="text-xs font-mono uppercase tracking-widest text-[#8AB9E8] bg-white/10 px-3 py-1 inline-block">
                        {{ $artwork->category }}
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight">{{ $artwork->title }}</h1>
                    <p class="text-lg text-[#F5E5D9] italic font-serif">
                        Oleh {{ $artwork->artist_name }}{{ $artwork->year ? ', ' . $artwork->year : '' }}
                    </p>
                </div>

                <div class="text-slate-200 text-sm leading-relaxed space-y-3">
                    {!! nl2br(e($artwork->description ?: 'Karya seni terkurasi dari koleksi Institut Seni dan Budaya Juwuu (JUWUU.).')) !!}
                </div>

                <div class="pt-6 border-t border-white/15 space-y-3">
                    <div class="flex justify-between text-xs font-mono border-b border-white/10 pb-2.5">
                        <span class="text-slate-400">Kreator</span>
                        <span class="text-white font-semibold">{{ $artwork->artist_name }}</span>
                    </div>
                    <div class="flex justify-between text-xs font-mono border-b border-white/10 pb-2.5">
                        <span class="text-slate-400">Kategori</span>
                        <span class="text-white">{{ $artwork->category }}</span>
                    </div>
                    <div class="flex justify-between text-xs font-mono border-b border-white/10 pb-2.5">
                        <span class="text-slate-400">Media / Material</span>
                        <span class="text-white">{{ $artwork->medium ?: '-' }}</span>
                    </div>
                    <div class="flex justify-between text-xs font-mono">
                        <span class="text-slate-400">Tahun</span>
                        <span class="text-[#8AB9E8]">{{ $artwork->year ?: '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if($relatedArtworks->isNotEmpty())
    <section class="py-20 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                <h2 class="text-2xl font-black text-[#142744]">Karya Terkait</h2>
                <a href="{{ route('artworks.index') }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#30628C]">Lihat Semua &rarr;</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($relatedArtworks as $rel)
                    <a href="{{ route('artworks.show', $rel->slug) }}" class="border border-slate-200 bg-[#F8FAFC] hover:border-[#142744] transition-colors group overflow-hidden block">
                        @if($rel->image_url)
                            <div class="aspect-[4/3] bg-slate-200 overflow-hidden border-b border-slate-200">
                                <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </div>
                        @endif
                        <div class="p-5">
                            <span class="text-[11px] font-mono uppercase text-[#30628C] block">{{ $rel->category }} {{ $rel->year ? '• ' . $rel->year : '' }}</span>
                            <h3 class="text-lg font-bold text-[#142744] mt-1">{{ $rel->title }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $rel->artist_name }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
