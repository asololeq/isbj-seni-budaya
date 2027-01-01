@extends('layouts.app', ['title' => 'Berita Kampus — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pt-section pb-gutter-xl border-b border-light-outline-variant">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span class="font-mono text-label-sm uppercase text-light-secondary">JURNAL &amp; LIPUTAN</span>
            <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">Berita Kampus</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                Liputan kegiatan akademik, simposium kuratorial, publikasi riset, dan pencapaian civitas akademika JUWUU.
            </p>
        </div>

        <div class="lg:col-span-5">
            <form method="GET" action="{{ route('news.index') }}" class="flex flex-col gap-gutter-xs">
                <label for="news-search" class="font-label text-label-md text-light-on-surface">Cari Berita</label>
                <div class="flex gap-gutter-sm">
                    <input id="news-search" type="search" name="search" value="{{ request('search') }}" placeholder="Judul atau topik berita..."
                        class="flex-1 px-gutter-md py-gutter-sm bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant rounded-sm font-body text-body-md focus:border-light-primary focus:outline-none">
                    <button type="submit" class="px-gutter-md py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-label text-label-md hover:bg-light-secondary transition-colors">
                        Cari
                    </button>
                    @if(request('search'))
                        <a href="{{ route('news.index') }}" class="px-gutter-md py-gutter-sm border border-light-outline-variant rounded-sm font-label text-label-md text-light-primary hover:bg-light-primary-container">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
    @if($news->isNotEmpty())
        <div class="flex flex-col divide-y divide-light-outline-variant border-y border-light-outline-variant">
            @foreach($news as $item)
                <article class="py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-center group">
                    @if($item->image_url)
                        <div class="md:col-span-4">
                            <a href="{{ route('news.show', $item->slug) }}" class="block overflow-hidden rounded-sm border border-light-outline-variant">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full aspect-[16/10] object-cover group-hover:scale-[1.02] transition-transform duration-300">
                            </a>
                        </div>
                    @endif

                    <div class="{{ $item->image_url ? 'md:col-span-8' : 'md:col-span-12' }} flex flex-col gap-gutter-xs">
                        <span class="font-mono text-label-sm uppercase text-light-secondary tabular-nums">
                            WARTA KAMPUS &middot; {{ ($item->published_at ?? $item->created_at)->format('d M Y') }}
                        </span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">
                            <a href="{{ route('news.show', $item->slug) }}" class="hover:text-light-secondary transition-colors">{{ $item->title }}</a>
                        </h2>
                        <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">
                            {{ $item->excerpt ?: \Illuminate\Support\Str::limit($item->content, 180) }}
                        </p>
                        <div class="pt-gutter-xs">
                            <a href="{{ route('news.show', $item->slug) }}" class="font-label text-label-md text-light-primary border-b border-light-primary pb-0.5 hover:text-light-secondary">
                                Baca Liputan &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($news->hasPages())
            <div class="pt-gutter-xl">
                {{ $news->links() }}
            </div>
        @endif
    @else
        <x-empty-state
            title="Berita Tidak Ditemukan"
            message="{{ request('search') ? 'Tidak ada berita yang cocok dengan kata kunci pencarian Anda.' : 'Saat ini belum ada berita yang dipublikasikan.' }}"
        />
    @endif
</section>
@endsection
