@extends('layouts.app', ['title' => $news->title . ' — Berita JUWUU.'])

@section('content')
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pt-section pb-gutter-xl border-b border-light-outline-variant">
    <div class="max-w-3xl flex flex-col gap-gutter-md">
        <a href="{{ route('news.index') }}" class="font-label text-label-md text-light-primary hover:text-light-secondary w-fit">
            &larr; Kembali ke Berita Kampus
        </a>
        <span class="font-mono text-label-sm uppercase text-light-secondary tabular-nums">
            WARTA KAMPUS &middot; {{ ($news->published_at ?? $news->created_at)->format('d F Y') }}{{ $news->user ? ' · ' . $news->user->name : '' }}
        </span>
        <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">
            {{ $news->title }}
        </h1>
    </div>
</section>

<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
    <article class="max-w-3xl flex flex-col gap-gutter-xl">
        @if($news->image_url)
            <figure class="border border-light-outline-variant rounded-sm overflow-hidden bg-light-surface-container-lowest">
                <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="w-full aspect-[16/9] object-cover">
            </figure>
        @endif

        @if($news->excerpt)
            <p class="font-body text-body-lg text-light-on-surface border-l-2 border-light-primary pl-gutter-md">
                {{ $news->excerpt }}
            </p>
        @endif

        <div class="font-body text-body-md text-light-on-surface space-y-4">
            {!! nl2br(e($news->content)) !!}
        </div>

        <div class="pt-gutter-lg border-t border-light-outline-variant flex items-center justify-between">
            <a href="{{ route('news.index') }}" class="font-label text-label-lg text-light-primary border-b border-light-primary pb-0.5 hover:text-light-secondary">
                &larr; Daftar Berita
            </a>
            <span class="font-mono text-label-sm uppercase text-light-on-surface-variant">JURNAL ISBJ</span>
        </div>
    </article>
</section>

@if($relatedNews->isNotEmpty())
    <section class="border-t border-light-outline-variant bg-light-surface-container-lowest">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
            <x-section-heading title="Berita Lainnya" subtitle="JURNAL & LIPUTAN" />
            <div class="flex flex-col divide-y divide-light-outline-variant border-y border-light-outline-variant">
                @foreach($relatedNews as $rel)
                    <article class="py-gutter-md flex flex-col sm:flex-row sm:items-baseline justify-between gap-gutter-sm">
                        <a href="{{ route('news.show', $rel->slug) }}" class="font-headline text-title-lg text-light-on-surface hover:text-light-secondary">
                            {{ $rel->title }}
                        </a>
                        <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums shrink-0">
                            {{ ($rel->published_at ?? $rel->created_at)->format('d M Y') }}
                        </span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
