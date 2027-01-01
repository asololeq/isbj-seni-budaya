@extends('layouts.app', ['title' => 'Fasilitas Kampus — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pt-section pb-gutter-xl border-b border-light-outline-variant">
    <div class="max-w-3xl flex flex-col gap-gutter-md">
        <span class="font-mono text-label-sm uppercase text-light-secondary">INFRASTRUKTUR KAMPUS</span>
        <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">Fasilitas &amp; Studio</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
            Ruang studio penciptaan, laboratorium fabrikasi &amp; media baru, galeri pamer publik, serta perpustakaan arsip seni JUWUU.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
    @if($facilities->isNotEmpty())
        <div class="flex flex-col divide-y divide-light-outline-variant border-y border-light-outline-variant">
            @foreach($facilities as $fac)
                <article class="py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-start">
                    <div class="md:col-span-5">
                        @if($fac->image_url)
                            <img src="{{ $fac->image_url }}" alt="{{ $fac->name }}" class="w-full aspect-[16/10] object-cover rounded-sm border border-light-outline-variant">
                        @else
                            <div class="w-full aspect-[16/10] bg-light-primary-container border border-light-outline-variant rounded-sm flex items-center justify-center p-gutter-lg">
                                <span class="font-mono text-label-sm uppercase text-light-primary">{{ $fac->name }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="md:col-span-7 flex flex-col gap-gutter-sm">
                        <span class="font-mono text-label-sm uppercase text-light-secondary">SARANA &amp; LABORATORIUM</span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">{{ $fac->name }}</h2>
                        @if($fac->description)
                            <p class="font-body text-body-md text-light-on-surface">{{ $fac->description }}</p>
                        @endif
                        @if($fac->content)
                            <div class="font-body text-body-md text-light-on-surface-variant pt-gutter-xs">
                                {!! nl2br(e($fac->content)) !!}
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        @if($facilities->hasPages())
            <div class="pt-gutter-xl">
                {{ $facilities->links() }}
            </div>
        @endif
    @else
        <x-empty-state title="Data Fasilitas Belum Tersedia" message="Daftar fasilitas dan studio kampus sedang diperbarui oleh pengelola." />
    @endif
</section>
@endsection
