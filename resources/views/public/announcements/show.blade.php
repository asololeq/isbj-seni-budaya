@extends('layouts.app', ['title' => $announcement->title . ' — Pengumuman JUWUU.'])

@section('content')
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pt-section pb-gutter-xl border-b border-light-outline-variant">
    <div class="max-w-3xl flex flex-col gap-gutter-md">
        <a href="{{ route('announcements.index') }}" class="font-label text-label-md text-light-primary hover:text-light-secondary w-fit">
            &larr; Kembali ke Pengumuman
        </a>
        <div class="flex flex-wrap items-center gap-gutter-md">
            <span class="px-gutter-sm py-gutter-xs bg-light-tertiary-container text-light-on-tertiary-container rounded-sm font-mono text-label-sm uppercase">
                EDARAN RESMI
            </span>
            <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">
                {{ ($announcement->published_at ?? $announcement->created_at)->format('d F Y') }}
            </span>
        </div>
        <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
            {{ $announcement->title }}
        </h1>
    </div>
</section>

<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
    <div class="max-w-3xl flex flex-col gap-gutter-xl">
        <div class="font-body text-body-md text-light-on-surface space-y-4">
            {!! nl2br(e($announcement->content)) !!}
        </div>

        @if($announcement->attachment_url)
            <div class="bg-light-primary-container text-light-on-primary-container border border-light-outline-variant rounded-sm p-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                <div>
                    <span class="font-mono text-label-sm uppercase text-light-secondary block mb-gutter-xs">DOKUMEN LAMPIRAN</span>
                    <p class="font-title text-title-md text-light-on-primary-container">Unduh dokumen resmi pendukung pengumuman ini.</p>
                </div>
                <a href="{{ $announcement->attachment_url }}" target="_blank" rel="noopener"
                    class="shrink-0 inline-flex items-center justify-center px-gutter-lg py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-label text-label-md hover:bg-light-secondary transition-colors">
                    Buka Lampiran &nearr;
                </a>
            </div>
        @endif

        <div class="pt-gutter-lg border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('announcements.index') }}" class="font-label text-label-lg text-light-primary border-b border-light-primary pb-0.5 hover:text-light-secondary">
                &larr; Daftar Pengumuman
            </a>
            <a href="{{ route('contact') }}" class="px-gutter-lg py-gutter-sm bg-light-surface-container-lowest text-light-primary border border-light-outline-variant rounded-sm font-label text-label-md hover:bg-light-primary-container hover:border-light-primary transition-colors">
                Hubungi Sekretariat
            </a>
        </div>
    </div>
</section>
@endsection
