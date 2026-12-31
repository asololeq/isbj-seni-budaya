@extends('layouts.app', ['title' => $exhibition->title . ' — Agenda Pameran JUWUU.'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <a href="{{ route('exhibitions.index') }}" class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono hover:underline inline-block">&larr; Kembali ke Agenda Pameran</a>
        @php($tStatus = $exhibition->temporal_status)
        <div class="flex flex-wrap items-center gap-3 text-xs font-mono text-slate-300">
            <span class="px-2.5 py-1 font-bold uppercase {{ $tStatus === 'ongoing' ? 'bg-[#DCEEFF] text-[#142744]' : ($tStatus === 'upcoming' ? 'bg-[#F5E5D9] text-[#142744]' : 'bg-white/15 text-white') }}">
                {{ $exhibition->temporal_status_label }}
            </span>
            <span>&bull;</span>
            <span>{{ $exhibition->start_date->format('d M Y') }} &ndash; {{ $exhibition->end_date->format('d M Y') }}</span>
            <span>&bull;</span>
            <span>{{ $exhibition->location }}</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-tight">
            {{ $exhibition->title }}
        </h1>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        @if($exhibition->image_url)
            <div class="aspect-[16/9] bg-slate-100 border border-slate-200 overflow-hidden">
                <img src="{{ $exhibition->image_url }}" alt="{{ $exhibition->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="bg-[#F8FAFC] border border-slate-200 p-6 grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs font-mono">
            <div>
                <span class="text-slate-500 block uppercase mb-1">Tanggal Pelaksanaan</span>
                <span class="font-bold text-[#142744]">{{ $exhibition->start_date->format('d M Y') }} &ndash; {{ $exhibition->end_date->format('d M Y') }}</span>
            </div>
            <div>
                <span class="text-slate-500 block uppercase mb-1">Lokasi Pameran</span>
                <span class="font-bold text-[#142744]">{{ $exhibition->location }}</span>
            </div>
            <div>
                <span class="text-slate-500 block uppercase mb-1">Status Agenda</span>
                <span class="font-bold text-[#30628C] uppercase">{{ $exhibition->temporal_status_label }}</span>
            </div>
        </div>

        <div class="text-slate-700 leading-relaxed text-sm sm:text-base space-y-4">
            {!! nl2br(e($exhibition->description)) !!}
        </div>

        <div class="pt-8 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('exhibitions.index') }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#30628C] transition-colors">
                &larr; Kembali ke Agenda
            </a>
            <a href="{{ route('contact') }}" class="px-6 py-3 bg-[#142744] text-white text-xs font-bold uppercase tracking-widest hover:bg-[#30628C] transition-colors">
                Informasi Kunjungan Galeri
            </a>
        </div>

        @if($otherExhibitions->isNotEmpty())
            <div class="pt-10 border-t border-slate-200 space-y-6">
                <h2 class="text-xl font-bold text-[#142744]">Agenda Pameran Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($otherExhibitions as $other)
                        <a href="{{ route('exhibitions.show', $other->slug) }}" class="border border-slate-200 p-5 bg-[#F8FAFC] hover:border-[#142744] transition-colors block">
                            <span class="text-[11px] font-mono text-[#30628C] block mb-1">{{ $other->temporal_status_label }} &bull; {{ $other->start_date->format('d M Y') }}</span>
                            <h3 class="text-sm font-bold text-[#142744] line-clamp-2">{{ $other->title }}</h3>
                            <p class="text-xs text-slate-500 mt-1">{{ $other->location }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
