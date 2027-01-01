@extends('layouts.app', ['title' => 'Pengumuman Akademik — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pt-section pb-gutter-xl border-b border-light-outline-variant">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span class="font-mono text-label-sm uppercase text-light-secondary">PENGUMUMAN RESMI</span>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">Informasi Akademik</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                Edaran resmi akademik, panggilan terbuka proposal pameran, serta jadwal layanan studio di lingkungan JUWUU.
            </p>
        </div>

        <div class="lg:col-span-5">
            <form method="GET" action="{{ route('announcements.index') }}" class="flex flex-col gap-gutter-xs">
                <label for="announcement-search" class="font-label text-label-md text-light-on-surface">Cari Pengumuman</label>
                <div class="flex gap-gutter-sm">
                    <input id="announcement-search" type="search" name="search" value="{{ request('search') }}" placeholder="Kata kunci edaran..."
                        class="flex-1 px-gutter-md py-gutter-sm bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded-sm font-body text-body-md focus:border-light-primary focus:outline-none">
                    <button type="submit" class="px-gutter-md py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-label text-label-md hover:bg-light-secondary transition-colors">
                        Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('announcements.index') }}" class="px-gutter-md py-gutter-sm border border-light-outline-variant rounded-sm font-label text-label-md text-light-primary hover:bg-light-primary-container">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
    @if($announcements->isNotEmpty())
        <div class="flex flex-col divide-y divide-light-outline-variant border-y border-light-outline-variant">
            @foreach($announcements as $ann)
                <article class="py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-baseline">
                    <div class="md:col-span-3 flex flex-col gap-gutter-xs">
                        <span class="px-gutter-sm py-gutter-xs bg-light-tertiary-container text-light-on-tertiary-container rounded-sm font-mono text-label-sm uppercase w-fit">
                            EDARAN RESMI
                        </span>
                        <span class="font-mono text-label-md text-light-on-surface-variant tabular-nums">
                            {{ ($ann->published_at ?? $ann->created_at)->format('d M Y') }}
                        </span>
                    </div>

                    <div class="md:col-span-7 flex flex-col gap-gutter-xs">
                        <h2 class="font-headline text-headline-md text-light-on-surface">
                            <a href="{{ route('announcements.show', $ann->slug) }}" class="hover:text-light-secondary transition-colors">{{ $ann->title }}</a>
                        </h2>
                        <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">
                            {{ \Illuminate\Support\Str::limit($ann->content, 190) }}
                        </p>
                    </div>

                    <div class="md:col-span-2 md:text-right flex md:flex-col md:items-end justify-between gap-gutter-xs">
                        <a href="{{ route('announcements.show', $ann->slug) }}" class="font-label text-label-md text-light-primary border-b border-light-primary pb-0.5 hover:text-light-secondary">
                            Detail &rarr;
                        </a>
                        @if($ann->attachment_url)
                            <span class="font-mono text-label-sm text-light-secondary uppercase">Lampiran</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        @if($announcements->hasPages())
            <div class="pt-gutter-xl">
                {{ $announcements->links() }}
            </div>
        @endif
    @else
        <x-empty-state
            title="Pengumuman Tidak Ditemukan"
            message="{{ request('search') ? 'Tidak ada pengumuman yang sesuai dengan pencarian Anda.' : 'Saat ini belum ada pengumuman resmi yang dipublikasikan.' }}"
        />
    @endif
</section>
@endsection
