@extends('layouts.app', ['title' => 'Agenda Pameran — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Agenda & Pergelaran</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Agenda Pameran</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Jadwal kegiatan pameran seni rupa, pergelaran lintas disiplin, dan presentasi karya civitas akademika JUWUU. baik yang sedang berlangsung, mendatang, maupun arsip selesai.
        </p>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Filter Waktu & Pencarian -->
        <div class="space-y-6 pb-8 border-b border-slate-200">
            <div class="flex flex-wrap items-center gap-2.5">
                @php($tabs = ['all' => 'Semua Agenda', 'ongoing' => 'Sedang Berlangsung', 'upcoming' => 'Mendatang', 'completed' => 'Selesai'])
                @foreach($tabs as $key => $label)
                    <a href="{{ route('exhibitions.index', array_filter(['waktu' => $key === 'all' ? null : $key, 'search' => request('search')])) }}"
                        class="px-4 py-2 text-xs font-mono uppercase tracking-wider rounded-full border transition-colors {{ $activeFilter === $key ? 'bg-[#142744] text-white border-[#142744] font-bold' : 'bg-white text-[#142744] border-[#C5C6CE] hover:bg-[#DCEEFF]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('exhibitions.index') }}" class="flex flex-col sm:flex-row gap-3">
                @if($activeFilter !== 'all')
                    <input type="hidden" name="waktu" value="{{ $activeFilter }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul pameran atau lokasi galeri..."
                    class="flex-1 px-4 py-2.5 text-sm bg-white border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
                <div class="flex gap-2">
                    <button type="submit" class="px-6 py-2.5 bg-[#142744] text-white text-xs font-bold uppercase tracking-widest rounded-sm hover:bg-[#30628C] transition-colors">
                        Cari
                    </button>
                    @if(request()->hasAny(['search', 'waktu']))
                        <a href="{{ route('exhibitions.index') }}" class="px-4 py-2.5 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#F2F4F6]">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        @if($exhibitions->isNotEmpty())
            <div class="space-y-6">
                @foreach($exhibitions as $exh)
                    @php($tStatus = $exh->temporal_status)
                    <article class="border border-slate-200 hover:border-[#142744] transition-colors bg-[#F8FAFC] flex flex-col md:flex-row overflow-hidden group">
                        @if($exh->image_url)
                            <a href="{{ route('exhibitions.show', $exh->slug) }}" class="md:w-72 shrink-0 aspect-[16/10] md:aspect-auto bg-slate-200 overflow-hidden border-b md:border-b-0 md:border-r border-slate-200">
                                <img src="{{ $exh->image_url }}" alt="{{ $exh->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            </a>
                        @endif
                        <div class="p-6 sm:p-8 flex-1 flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div class="space-y-2.5 max-w-2xl">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="px-2.5 py-1 text-[10px] font-mono uppercase tracking-widest font-bold
                                        {{ $tStatus === 'ongoing' ? 'bg-[#142744] text-white' : ($tStatus === 'upcoming' ? 'bg-[#F5E5D9] text-[#221A13]' : 'bg-[#ECEEF0] text-[#44474D]') }}">
                                        {{ $exh->temporal_status_label }}
                                    </span>
                                    <span class="text-xs font-mono text-[#30628C] font-semibold">
                                        {{ $exh->start_date->format('d M Y') }} &ndash; {{ $exh->end_date->format('d M Y') }}
                                    </span>
                                </div>
                                <h2 class="text-2xl font-bold text-[#142744] group-hover:text-[#30628C] transition-colors">
                                    <a href="{{ route('exhibitions.show', $exh->slug) }}">{{ $exh->title }}</a>
                                </h2>
                                <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">{{ $exh->description }}</p>
                                <p class="text-xs text-slate-500 font-mono">Lokasi: {{ $exh->location }}</p>
                            </div>
                            <div class="shrink-0">
                                <a href="{{ route('exhibitions.show', $exh->slug) }}" class="inline-flex items-center text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#30628C] transition-colors">
                                    Lihat Info Lengkap &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($exhibitions->hasPages())
                <div class="pt-6">
                    {{ $exhibitions->links() }}
                </div>
            @endif
        @else
            <x-empty-state
                title="Agenda Pameran Tidak Ditemukan"
                message="Belum ada pameran yang terdaftar pada kategori waktu atau kata kunci pencarian ini."
            />
        @endif
    </div>
</section>
@endsection
