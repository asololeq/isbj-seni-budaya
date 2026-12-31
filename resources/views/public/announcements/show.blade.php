@extends('layouts.app', ['title' => $announcement->title . ' — Pengumuman JUWUU.'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <a href="{{ route('announcements.index') }}" class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono hover:underline inline-block">&larr; Kembali ke Daftar Pengumuman</a>
        <div class="flex flex-wrap items-center gap-3 text-xs font-mono text-slate-300">
            <span class="bg-[#F5E5D9] text-[#142744] px-2.5 py-1 font-bold uppercase">Pengumuman Resmi</span>
            <span>&bull;</span>
            <span>{{ ($announcement->published_at ?? $announcement->created_at)->format('d F Y') }}</span>
            @if($announcement->user)
                <span>&bull;</span>
                <span>{{ $announcement->user->name }}</span>
            @endif
        </div>
        <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight">
            {{ $announcement->title }}
        </h1>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-slate-700 leading-relaxed text-sm sm:text-base space-y-4">
            {!! nl2br(e($announcement->content)) !!}
        </div>

        @if($announcement->attachment_url)
            <div class="bg-[#DCEEFF]/50 border border-[#C5C6CE] p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-[11px] font-mono uppercase tracking-widest text-[#30628C] block">Lampiran Resmi</span>
                    <p class="text-sm font-bold text-[#142744]">Dokumen pendukung pengumuman tersedia untuk diunduh.</p>
                </div>
                <a href="{{ $announcement->attachment_url }}" target="_blank" rel="noopener"
                    class="shrink-0 inline-flex items-center justify-center px-5 py-2.5 bg-[#142744] text-white text-xs font-bold uppercase tracking-wider hover:bg-[#30628C] transition-colors">
                    Buka / Unduh Lampiran &nearr;
                </a>
            </div>
        @endif

        <div class="pt-8 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('announcements.index') }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#30628C] transition-colors">
                &larr; Pengumuman Lainnya
            </a>
            <a href="{{ route('contact') }}" class="px-5 py-2.5 border border-[#142744] text-[#142744] text-xs font-bold uppercase tracking-widest hover:bg-[#142744] hover:text-white transition-colors">
                Hubungi Sekretariat
            </a>
        </div>

        @if($recentAnnouncements->isNotEmpty())
            <div class="pt-10 border-t border-slate-200 space-y-4">
                <h2 class="text-lg font-bold text-[#142744]">Edaran Terbaru Lainnya</h2>
                <ul class="divide-y divide-slate-200 border border-slate-200 bg-[#F8FAFC]">
                    @foreach($recentAnnouncements as $rec)
                        <li class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <a href="{{ route('announcements.show', $rec->slug) }}" class="text-sm font-bold text-[#142744] hover:text-[#30628C]">{{ $rec->title }}</a>
                            <span class="text-xs font-mono text-slate-500 shrink-0">{{ ($rec->published_at ?? $rec->created_at)->format('d M Y') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</section>
@endsection
