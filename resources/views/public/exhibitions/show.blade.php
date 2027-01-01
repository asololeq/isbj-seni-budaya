@extends('layouts.app', ['title' => $exhibition->title . ' — Agenda Pameran JUWUU.'])

@section('content')
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pt-section pb-gutter-xl border-b border-light-outline-variant">
    <div class="max-w-4xl flex flex-col gap-gutter-md">
        <a href="{{ route('exhibitions.index') }}" class="font-label text-label-md text-light-primary hover:text-light-secondary w-fit">
            &larr; Kembali ke Agenda Pameran
        </a>

        @php($tStatus = $exhibition->temporal_status)
        <div class="flex flex-wrap items-center gap-gutter-md">
            <span class="px-gutter-sm py-gutter-xs rounded-sm font-mono text-label-sm uppercase
                {{ $tStatus === 'ongoing' ? 'bg-light-primary text-light-on-primary' : ($tStatus === 'upcoming' ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-light-surface-container text-light-on-surface-variant') }}">
                {{ $exhibition->temporal_status_label }}
            </span>
            <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">
                {{ $exhibition->start_date->format('d M Y') }} &ndash; {{ $exhibition->end_date->format('d M Y') }}
            </span>
        </div>

        <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
            {{ $exhibition->title }}
        </h1>
    </div>
</section>

<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
    <div class="max-w-4xl flex flex-col gap-gutter-xl">
        @if($exhibition->image_url)
            <figure class="border border-light-outline-variant rounded-sm overflow-hidden bg-light-surface-container-lowest">
                <img src="{{ $exhibition->image_url }}" alt="{{ $exhibition->title }}" class="w-full aspect-[16/9] object-cover">
            </figure>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md p-gutter-lg bg-light-surface-container-lowest border border-light-outline-variant rounded-sm">
            <div>
                <span class="font-mono text-label-sm uppercase text-light-on-surface-variant block mb-gutter-xs">RENTANG TANGGAL</span>
                <span class="font-mono text-body-md text-light-on-surface tabular-nums">
                    {{ $exhibition->start_date->format('d M Y') }} &ndash; {{ $exhibition->end_date->format('d M Y') }}
                </span>
            </div>
            <div>
                <span class="font-mono text-label-sm uppercase text-light-on-surface-variant block mb-gutter-xs">LOKASI GALERI</span>
                <span class="font-body text-body-md text-light-on-surface">{{ $exhibition->location }}</span>
            </div>
            <div>
                <span class="font-mono text-label-sm uppercase text-light-on-surface-variant block mb-gutter-xs">STATUS AGENDA</span>
                <span class="font-mono text-body-md text-light-secondary uppercase">{{ $exhibition->temporal_status_label }}</span>
            </div>
        </div>

        <div class="font-body text-body-md text-light-on-surface space-y-4">
            {!! nl2br(e($exhibition->description)) !!}
        </div>

        <div class="pt-gutter-lg border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('exhibitions.index') }}" class="font-label text-label-lg text-light-primary border-b border-light-primary pb-0.5 hover:text-light-secondary">
                &larr; Daftar Agenda Pameran
            </a>
            <a href="{{ route('contact') }}" class="px-gutter-lg py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-label text-label-md hover:bg-light-secondary transition-colors">
                Informasi Kunjungan Galeri
            </a>
        </div>
    </div>
</section>

@if($otherExhibitions->isNotEmpty())
    <section class="border-t border-light-outline-variant bg-light-surface-container-lowest">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
            <x-section-heading title="Agenda Lainnya" subtitle="PROGRAM KURATORIAL" />
            <div class="flex flex-col divide-y divide-light-outline-variant border-t border-b border-light-outline-variant">
                @foreach($otherExhibitions as $other)
                    <article class="py-gutter-lg grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-baseline">
                        <div class="md:col-span-3 font-mono text-label-sm text-light-secondary uppercase tabular-nums">
                            {{ $other->temporal_status_label }} &middot; {{ $other->start_date->format('d M Y') }}
                        </div>
                        <div class="md:col-span-6">
                            <a href="{{ route('exhibitions.show', $other->slug) }}" class="font-headline text-title-lg text-light-on-surface hover:text-light-secondary transition-colors">
                                {{ $other->title }}
                            </a>
                        </div>
                        <div class="md:col-span-3 md:text-right font-label text-label-md text-light-on-surface-variant">
                            {{ $other->location }}
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
