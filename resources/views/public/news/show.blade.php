@extends('layouts.app', ['title' => $news->title . ' — Berita JUWUU.'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <a href="{{ route('news.index') }}" class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono hover:underline inline-block">&larr; Kembali ke Daftar Berita</a>
        <div class="flex flex-wrap items-center gap-3 text-xs font-mono text-slate-300">
            <span class="bg-white/10 text-white px-2.5 py-1 uppercase">Berita Kampus</span>
            <span>&bull;</span>
            <span>{{ ($news->published_at ?? $news->created_at)->format('d F Y') }}</span>
            @if($news->user)
                <span>&bull;</span>
                <span>Oleh {{ $news->user->name }}</span>
            @endif
        </div>
        <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight">
            {{ $news->title }}
        </h1>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        @if($news->image_url)
            <div class="aspect-[16/9] bg-slate-100 border border-slate-200 overflow-hidden">
                <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        @if($news->excerpt)
            <p class="font-semibold text-lg text-[#142744] border-l-2 border-[#142744] pl-4 leading-relaxed">
                {{ $news->excerpt }}
            </p>
        @endif

        <div class="text-slate-700 leading-relaxed text-sm sm:text-base space-y-4">
            {!! nl2br(e($news->content)) !!}
        </div>

        <div class="pt-8 border-t border-slate-200 flex items-center justify-between">
            <a href="{{ route('news.index') }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#30628C] transition-colors">
                &larr; Daftar Berita
            </a>
            <span class="text-xs text-slate-400 font-mono">JUWUU. News Room</span>
        </div>

        @if($relatedNews->isNotEmpty())
            <div class="pt-12 border-t border-slate-200 space-y-6">
                <h2 class="text-xl font-bold text-[#142744]">Berita Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($relatedNews as $rel)
                        <a href="{{ route('news.show', $rel->slug) }}" class="border border-slate-200 p-5 bg-[#F8FAFC] hover:border-[#142744] transition-colors block">
                            <span class="text-[11px] font-mono text-slate-500 block mb-1">{{ ($rel->published_at ?? $rel->created_at)->format('d M Y') }}</span>
                            <h3 class="text-sm font-bold text-[#142744] line-clamp-2">{{ $rel->title }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
