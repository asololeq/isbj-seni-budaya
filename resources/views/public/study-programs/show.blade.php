@extends('layouts.app', ['title' => $program->name . ' — Program Studi JUWUU.'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-4">
            <a href="{{ route('study-programs.index') }}" class="text-xs uppercase tracking-widest text-[#8AB9E8] font-mono hover:underline inline-block">&larr; Kembali ke Daftar Program Studi</a>
            <div>
                <span class="text-xs uppercase tracking-[0.3em] bg-white/10 text-white px-3 py-1 font-mono inline-block">Program Studi JUWUU.</span>
            </div>
            <h1 class="text-4xl sm:text-6xl font-black tracking-tight">{{ $program->name }}</h1>
            @if($program->description)
                <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
                    {{ $program->description }}
                </p>
            @endif
        </div>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            <div class="lg:col-span-8 space-y-10">
                @if($program->image_url)
                    <div class="aspect-[16/9] bg-slate-100 border border-slate-200 overflow-hidden">
                        <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="space-y-4">
                    <h2 class="text-2xl sm:text-3xl font-black text-[#142744]">Profil & Kurikulum Program Studi</h2>
                    <div class="text-slate-700 leading-relaxed text-sm sm:text-base space-y-4">
                        {!! nl2br(e($program->content)) !!}
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-8">
                <div class="bg-[#F8FAFC] border border-slate-200 p-8 space-y-6">
                    <h3 class="text-xs font-mono uppercase tracking-widest text-[#142744] font-bold">Informasi Akademik</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Untuk konsultasi kurikulum, persyaratan portofolio, dan jadwal kunjungan studio pada Program Studi {{ $program->name }}, silakan hubungi Sekretariat Akademik JUWUU.
                    </p>
                    <a href="{{ route('contact') }}" class="block w-full text-center py-3 bg-[#142744] text-white text-xs font-bold uppercase tracking-widest hover:bg-[#30628C] transition-colors">
                        Hubungi Sekretariat Akademik
                    </a>
                </div>

                @if($otherPrograms->isNotEmpty())
                    <div class="border border-slate-200 p-8 space-y-4">
                        <h3 class="text-xs font-mono uppercase tracking-widest text-[#30628C] font-bold">Program Studi Lainnya</h3>
                        <ul class="divide-y divide-slate-200 text-sm">
                            @foreach($otherPrograms as $other)
                                <li class="py-3 first:pt-0 last:pb-0">
                                    <a href="{{ route('study-programs.show', $other->slug) }}" class="font-semibold text-[#142744] hover:text-[#30628C] transition-colors">
                                        {{ $other->name }} &rarr;
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
