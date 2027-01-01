@extends('layouts.app', ['title' => $program->name . ' — Program Studi JUWUU.'])

@section('content')
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pt-section pb-gutter-xl border-b border-light-outline-variant">
    <div class="max-w-3xl flex flex-col gap-gutter-md">
        <a href="{{ route('study-programs.index') }}" class="font-label text-label-md text-light-primary hover:text-light-secondary w-fit">
            &larr; Kembali ke Program Studi
        </a>
        <span class="font-mono text-label-sm uppercase text-light-secondary">PROGRAM AKADEMIK ISBJ</span>
        <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">{{ $program->name }}</h1>
        @if($program->description)
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">{{ $program->description }}</p>
        @endif
    </div>
</section>

<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <div class="lg:col-span-8 flex flex-col gap-gutter-xl">
            @if($program->image_url)
                <figure class="border border-light-outline-variant rounded-sm overflow-hidden bg-light-surface-container-lowest">
                    <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="w-full aspect-[16/9] object-cover">
                </figure>
            @endif

            <div class="flex flex-col gap-gutter-md">
                <span class="font-mono text-label-sm uppercase text-light-secondary">PROFIL &amp; KURIKULUM</span>
                <div class="font-body text-body-md text-light-on-surface space-y-4">
                    {!! nl2br(e($program->content)) !!}
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
            <div class="bg-light-primary-container text-light-on-primary-container border border-light-outline-variant rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
                <span class="font-mono text-label-sm uppercase text-light-secondary">SEKRETARIAT AKADEMIK</span>
                <p class="font-body text-body-md text-light-on-primary-container">
                    Konsultasi kurikulum, portofolio, dan jadwal kunjungan studio Program Studi {{ $program->name }}.
                </p>
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-gutter-lg py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-label text-label-lg hover:bg-light-secondary transition-colors">
                    Hubungi Akademik
                </a>
            </div>

            @if($otherPrograms->isNotEmpty())
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
                    <span class="font-mono text-label-sm uppercase text-light-secondary">PROGRAM STUDI LAINNYA</span>
                    <ul class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach($otherPrograms as $other)
                            <li class="py-gutter-sm first:pt-0 last:pb-0">
                                <a href="{{ route('study-programs.show', $other->slug) }}" class="font-label text-label-lg text-light-on-surface hover:text-light-secondary flex items-center justify-between">
                                    <span>{{ $other->name }}</span>
                                    <span>&rarr;</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</section>
@endsection
