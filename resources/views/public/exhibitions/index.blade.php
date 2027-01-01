@extends('layouts.app', ['title' => 'Agenda Pameran — Institut Seni dan Budaya Juwuu'])

@section('content')
<!-- Header + Filter Status -->
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pt-section pb-gutter-xl border-b border-light-outline-variant">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span class="font-mono text-label-sm uppercase text-light-secondary">PROGRAM KURATORIAL</span>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">Agenda Pameran</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                Jadwal pameran seni rupa, instalasi media baru, dan pergelaran terbuka yang diselenggarakan di galeri kampus JUWUU.
            </p>
        </div>

        <div class="lg:col-span-5">
            <form method="GET" action="{{ route('exhibitions.index') }}" class="flex flex-col gap-gutter-xs">
                @if($activeFilter !== 'all')
                    <input type="hidden" name="waktu" value="{{ $activeFilter }}">
                @endif
                <label for="exhibition-search" class="font-label text-label-md text-light-on-surface">Cari Agenda atau Lokasi</label>
                <div class="flex gap-gutter-sm">
                    <input id="exhibition-search" type="search" name="search" value="{{ request('search') }}" placeholder="Judul pameran atau galeri..."
                        class="flex-1 px-gutter-md py-gutter-sm bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded-sm font-body text-body-md focus:border-light-primary focus:outline-none">
                    <button type="submit" class="px-gutter-md py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-label text-label-md hover:bg-light-secondary transition-colors">
                        Cari
                    </button>
                    @if(request()->hasAny(['search', 'waktu']))
                        <a href="{{ route('exhibitions.index') }}" class="px-gutter-md py-gutter-sm border border-light-outline-variant rounded-sm font-label text-label-md text-light-primary hover:bg-light-primary-container">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @php($tabs = ['all' => 'Semua', 'ongoing' => 'Berlangsung', 'upcoming' => 'Mendatang', 'completed' => 'Selesai'])
    <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xl" role="group" aria-label="Filter status pameran">
        @foreach($tabs as $key => $label)
            <a href="{{ route('exhibitions.index', array_filter(['waktu' => $key === 'all' ? null : $key, 'search' => request('search')])) }}"
                class="inline-flex items-center px-gutter-md py-gutter-sm border rounded-full font-label text-label-md transition-colors duration-150 {{ $activeFilter === $key ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface-container-lowest text-light-on-surface border-light-outline-variant hover:bg-light-primary-container hover:border-light-primary' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
</section>

@if($exhibitions->isNotEmpty())
    @php($spotlight = $exhibitions->first())
    @php($remainingExhibitions = $exhibitions->slice(1))
    @php($spotStatus = $spotlight->temporal_status)

    <!-- Pameran Sorotan -->
    <section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section {{ $remainingExhibitions->isNotEmpty() ? 'border-b border-light-outline-variant' : '' }}">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-7">
                @if($spotlight->image_url)
                    <a href="{{ route('exhibitions.show', $spotlight->slug) }}" class="block overflow-hidden rounded-sm border border-light-outline-variant">
                        <img src="{{ $spotlight->image_url }}" alt="{{ $spotlight->title }}" class="w-full aspect-[16/9] object-cover hover:scale-[1.02] transition-transform duration-300">
                    </a>
                @else
                    <div class="w-full aspect-[16/9] bg-light-primary-container border border-light-outline-variant rounded-sm flex items-center justify-center p-gutter-xl">
                        <span class="font-display text-headline-md text-light-primary text-center">{{ $spotlight->title }}</span>
                    </div>
                @endif
            </div>
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-md">
                    <span class="px-gutter-sm py-gutter-xs rounded-sm font-mono text-label-sm uppercase
                        {{ $spotStatus === 'ongoing' ? 'bg-light-primary text-light-on-primary' : ($spotStatus === 'upcoming' ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-light-surface-container text-light-on-surface-variant') }}">
                        {{ $spotlight->temporal_status_label }}
                    </span>
                    <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">
                        {{ $spotlight->start_date->format('d M Y') }} &ndash; {{ $spotlight->end_date->format('d M Y') }}
                    </span>
                </div>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
                    <a href="{{ route('exhibitions.show', $spotlight->slug) }}" class="hover:text-light-secondary transition-colors">{{ $spotlight->title }}</a>
                </h2>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty line-clamp-3">
                    {{ $spotlight->description }}
                </p>
                <div class="py-gutter-md border-y border-light-outline-variant flex flex-col gap-gutter-xs">
                    <span class="font-mono text-label-sm text-light-on-surface-variant">LOKASI: {{ $spotlight->location }}</span>
                </div>
                <a href="{{ route('exhibitions.show', $spotlight->slug) }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-md bg-light-primary text-light-on-primary rounded-sm font-label text-label-lg hover:bg-light-secondary transition-colors w-fit">
                    <span>Lihat Detail Pameran</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Daftar Agenda Terstruktur 12-Kolom -->
    @if($remainingExhibitions->isNotEmpty())
        <section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
            <div class="flex flex-col divide-y divide-light-outline-variant border-t border-b border-light-outline-variant">
                @foreach($remainingExhibitions as $exh)
                    @php($tStatus = $exh->temporal_status)
                    <article class="py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-baseline">
                        <div class="md:col-span-3 flex flex-col gap-gutter-xs">
                            <span class="px-gutter-sm py-gutter-xs rounded-sm font-mono text-label-sm uppercase w-fit
                                {{ $tStatus === 'ongoing' ? 'bg-light-primary text-light-on-primary' : ($tStatus === 'upcoming' ? 'bg-light-tertiary-container text-light-on-tertiary-container' : 'bg-light-surface-container text-light-on-surface-variant') }}">
                                {{ $exh->temporal_status_label }}
                            </span>
                            <span class="font-mono text-label-md text-light-on-surface-variant tabular-nums">
                                {{ $exh->start_date->format('d M') }} &ndash; {{ $exh->end_date->format('d M Y') }}
                            </span>
                        </div>
                        <div class="md:col-span-6 flex flex-col gap-gutter-xs">
                            <h3 class="font-headline text-headline-md text-light-on-surface">
                                <a href="{{ route('exhibitions.show', $exh->slug) }}" class="hover:text-light-secondary transition-colors">{{ $exh->title }}</a>
                            </h3>
                            <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">{{ $exh->description }}</p>
                        </div>
                        <div class="md:col-span-3 md:text-right flex md:flex-col md:items-end justify-between gap-gutter-xs">
                            <span class="font-label text-label-md text-light-primary">{{ $exh->location }}</span>
                            <a href="{{ route('exhibitions.show', $exh->slug) }}" class="font-mono text-label-sm uppercase text-light-secondary hover:underline">
                                Detail &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($exhibitions->hasPages())
                <div class="pt-gutter-xl">
                    {{ $exhibitions->links() }}
                </div>
            @endif
        </section>
    @elseif($exhibitions->hasPages())
        <section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pb-section">
            {{ $exhibitions->links() }}
        </section>
    @endif
@else
    <section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
        <x-empty-state
            title="Agenda Pameran Tidak Ditemukan"
            message="Belum ada pameran yang terdaftar pada kategori waktu atau pencarian ini."
        />
    </section>
@endif
@endsection
