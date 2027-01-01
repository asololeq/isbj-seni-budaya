@extends('layouts.app', ['title' => $artwork->title . ' — Galeri Karya JUWUU.'])

@section('content')
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
    <div class="mb-gutter-xl pb-gutter-md border-b border-light-outline-variant flex items-center justify-between gap-gutter-md">
        <a href="{{ route('artworks.index') }}" class="font-label text-label-md text-light-primary hover:text-light-secondary">
            &larr; Kembali ke Galeri Karya
        </a>
        <span class="font-mono text-label-sm uppercase text-light-on-surface-variant">ARSIP KARYA</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <!-- Visual Utama Karya -->
        <div class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-sm p-gutter-md">
            @if($artwork->image_url)
                <img src="{{ $artwork->image_url }}" alt="{{ $artwork->title }} oleh {{ $artwork->artist_name }}"
                    class="w-full h-auto max-h-[680px] object-contain mx-auto rounded-sm">
            @else
                <div class="aspect-[4/3] bg-light-surface-container-low flex items-center justify-center font-mono text-label-sm text-light-on-surface-variant">
                    VISUAL KARYA
                </div>
            @endif
        </div>

        <!-- Spesifikasi & Catatan Kuratorial -->
        <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-mono text-label-sm uppercase text-light-secondary">
                    {{ $artwork->category }}{{ $artwork->year ? ' · ' . $artwork->year : '' }}
                </span>
                <h1 class="font-display text-display-md-mobile lg:text-headline-lg text-light-on-surface text-balance">
                    {{ $artwork->title }}
                </h1>
                <p class="font-headline text-title-md text-light-on-surface-variant">
                    Oleh {{ $artwork->artist_name }}
                </p>
            </div>

            <div class="border-y border-light-outline-variant divide-y divide-light-outline-variant">
                <div class="py-gutter-sm flex justify-between gap-gutter-md">
                    <span class="font-mono text-label-sm uppercase text-light-on-surface-variant">KREATOR</span>
                    <span class="font-body text-body-md text-light-on-surface text-right">{{ $artwork->artist_name }}</span>
                </div>
                <div class="py-gutter-sm flex justify-between gap-gutter-md">
                    <span class="font-mono text-label-sm uppercase text-light-on-surface-variant">KATEGORI</span>
                    <span class="font-body text-body-md text-light-on-surface text-right">{{ $artwork->category }}</span>
                </div>
                <div class="py-gutter-sm flex justify-between gap-gutter-md">
                    <span class="font-mono text-label-sm uppercase text-light-on-surface-variant">MEDIA</span>
                    <span class="font-body text-body-md text-light-on-surface text-right">{{ $artwork->medium ?: '-' }}</span>
                </div>
                <div class="py-gutter-sm flex justify-between gap-gutter-md">
                    <span class="font-mono text-label-sm uppercase text-light-on-surface-variant">TAHUN</span>
                    <span class="font-mono text-body-md text-light-on-surface tabular-nums">{{ $artwork->year ?: '-' }}</span>
                </div>
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <span class="font-mono text-label-sm uppercase text-light-secondary">CATATAN KURATORIAL</span>
                <div class="font-body text-body-md text-light-on-surface-variant space-y-3">
                    {!! nl2br(e($artwork->description ?: 'Karya seni terkurasi dari koleksi Institut Seni dan Budaya Juwuu (JUWUU.).')) !!}
                </div>
            </div>
        </div>
    </div>
</section>

@if($relatedArtworks->isNotEmpty())
    <section class="border-t border-light-outline-variant bg-light-surface-container-lowest">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
            <x-section-heading
                title="Karya Terkait"
                subtitle="EKSPLORASI LANJUTAN"
                actionText="Lihat Galeri Lengkap"
                actionUrl="{{ route('artworks.index') }}"
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-xl">
                @foreach($relatedArtworks as $rel)
                    <a href="{{ route('artworks.show', $rel->slug) }}" class="bg-light-surface border border-light-outline-variant hover:border-light-primary rounded-sm overflow-hidden flex flex-col transition-colors group">
                        @if($rel->image_url)
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}" class="w-full aspect-[4/3] object-cover border-b border-light-outline-variant group-hover:scale-[1.02] transition-transform duration-300">
                        @endif
                        <div class="p-gutter-lg flex flex-col gap-gutter-xs">
                            <span class="font-mono text-label-sm uppercase text-light-secondary tabular-nums">
                                {{ $rel->category }}{{ $rel->year ? ' · ' . $rel->year : '' }}
                            </span>
                            <h3 class="font-headline text-title-lg text-light-on-surface">{{ $rel->title }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $rel->artist_name }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
