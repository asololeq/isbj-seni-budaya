@extends('layouts.app', ['title' => 'Program Studi — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pt-section pb-gutter-xl border-b border-light-outline-variant">
    <div class="max-w-3xl flex flex-col gap-gutter-md">
        <span class="font-mono text-label-sm uppercase text-light-secondary">AKADEMIK</span>
        <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">Program Studi</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
            Program pendidikan tinggi seni rupa, desain, kriya, media baru, dan kajian kuratorial yang berbasis praktik studio serta riset budaya.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
    @if($programs->isNotEmpty())
        <div class="flex flex-col divide-y divide-light-outline-variant border-y border-light-outline-variant">
            @foreach($programs as $prodi)
                <article class="py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg items-center group">
                    <div class="md:col-span-4">
                        @if($prodi->image_url)
                            <a href="{{ route('study-programs.show', $prodi->slug) }}" class="block overflow-hidden rounded-sm border border-light-outline-variant">
                                <img src="{{ $prodi->image_url }}" alt="{{ $prodi->name }}" class="w-full aspect-[16/10] object-cover group-hover:scale-[1.02] transition-transform duration-300">
                            </a>
                        @else
                            <span class="font-mono text-label-sm uppercase text-light-secondary">PROGRAM AKADEMIK ISBJ</span>
                        @endif
                    </div>

                    <div class="md:col-span-6 flex flex-col gap-gutter-xs">
                        <span class="font-mono text-label-sm uppercase text-light-secondary">STUDIO &amp; KURIKULUM</span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">
                            <a href="{{ route('study-programs.show', $prodi->slug) }}" class="hover:text-light-secondary transition-colors">{{ $prodi->name }}</a>
                        </h2>
                        <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">
                            {{ $prodi->description ?: \Illuminate\Support\Str::limit($prodi->content, 180) }}
                        </p>
                    </div>

                    <div class="md:col-span-2 md:text-right">
                        <a href="{{ route('study-programs.show', $prodi->slug) }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary border-b border-light-primary pb-0.5 hover:text-light-secondary">
                            <span>Kurikulum</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        @if($programs->hasPages())
            <div class="pt-gutter-xl">
                {{ $programs->links() }}
            </div>
        @endif
    @else
        <x-empty-state title="Program Studi Belum Tersedia" message="Informasi program studi sedang diperbarui oleh bagian akademik." />
    @endif
</section>
@endsection
