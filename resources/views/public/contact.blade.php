@extends('layouts.app', ['title' => 'Kontak Institusi — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pt-section pb-gutter-xl border-b border-light-outline-variant">
    <div class="max-w-3xl flex flex-col gap-gutter-md">
        <span class="font-mono text-label-sm uppercase text-light-secondary">KORESPONDENSI RESMI</span>
        <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">Kontak Institusi</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
            Informasi lokasi kampus, jadwal operasional galeri, serta direktori korespondensi unit kerja Institut Seni dan Budaya Juwuu (ISBJ).
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <!-- Alamat Kampus & Jam Layanan -->
        <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
            <div class="bg-light-primary-container text-light-on-primary-container border border-light-outline-variant rounded-sm p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                <span class="font-mono text-label-sm uppercase text-light-secondary">KAMPUS UTAMA</span>
                <h2 class="font-headline text-headline-md text-light-on-primary-container">Institut Seni dan Budaya Juwuu</h2>
                <p class="font-body text-body-md text-light-on-primary-container">
                    Jl. Seniman Raya No. 42, Kompleks Kesenian Kontemporer, Kota Juwuu, Indonesia 55221.
                </p>
                <div class="pt-gutter-md border-t border-light-outline-variant flex flex-col gap-gutter-xs font-mono text-label-md">
                    <span>EMAIL: <a href="mailto:sekretariat@juwuu.ac.id" class="underline hover:text-light-secondary">sekretariat@juwuu.ac.id</a></span>
                    <span class="tabular-nums">TELP: <a href="tel:+622155558988" class="underline hover:text-light-secondary">(021) 555-JUWUU</a></span>
                </div>
            </div>

            <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-sm p-gutter-lg flex flex-col gap-gutter-md">
                <span class="font-mono text-label-sm uppercase text-light-secondary">WAKTU OPERASIONAL</span>
                <ul class="flex flex-col divide-y divide-light-outline-variant">
                    <li class="py-gutter-sm first:pt-0 flex flex-col sm:flex-row sm:justify-between gap-1">
                        <span class="font-body text-body-md text-light-on-surface-variant">Administrasi Akademik</span>
                        <span class="font-mono text-label-md text-light-on-surface tabular-nums">Sen &ndash; Jum, 08.00 &ndash; 16.00</span>
                    </li>
                    <li class="py-gutter-sm flex flex-col sm:flex-row sm:justify-between gap-1">
                        <span class="font-body text-body-md text-light-on-surface-variant">Galeri Utama Publik</span>
                        <span class="font-mono text-label-md text-light-on-surface tabular-nums">Sel &ndash; Min, 10.00 &ndash; 18.00</span>
                    </li>
                    <li class="py-gutter-sm last:pb-0 flex flex-col sm:flex-row sm:justify-between gap-1">
                        <span class="font-body text-body-md text-light-on-surface-variant">Perpustakaan &amp; Arsip</span>
                        <span class="font-mono text-label-md text-light-on-surface tabular-nums">Sen &ndash; Sab, 09.00 &ndash; 17.00</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Direktori Unit Korespondensi -->
        <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
            <div class="border-b border-light-outline-variant pb-gutter-md">
                <span class="font-mono text-label-sm uppercase text-light-secondary block mb-gutter-xs">SALURAN LANGSUNG</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Direktori Unit Kerja</h2>
            </div>

            <div class="flex flex-col divide-y divide-light-outline-variant border-y border-light-outline-variant">
                <div class="py-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-mono text-label-sm uppercase text-light-secondary">AKADEMIK &amp; STUDI</span>
                        <h3 class="font-headline text-title-lg text-light-on-surface">Sekretariat Akademik &amp; Program Studi</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">Informasi kurikulum, kalender akademik, dan layanan kemahasiswaan.</p>
                    </div>
                    <a href="mailto:akademik@juwuu.ac.id" class="shrink-0 inline-flex items-center justify-center px-gutter-md py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-mono text-label-md hover:bg-light-secondary transition-colors">
                        akademik@juwuu.ac.id
                    </a>
                </div>

                <div class="py-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-mono text-label-sm uppercase text-light-secondary">GALERI &amp; PAMERAN</span>
                        <h3 class="font-headline text-title-lg text-light-on-surface">Unit Kuratorial &amp; Galeri Kampus</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">Kerja sama pameran, kunjungan rombongan kuratorial, dan peminjaman ruang.</p>
                    </div>
                    <a href="mailto:kuratorial@juwuu.ac.id" class="shrink-0 inline-flex items-center justify-center px-gutter-md py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-mono text-label-md hover:bg-light-secondary transition-colors">
                        kuratorial@juwuu.ac.id
                    </a>
                </div>

                <div class="py-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-mono text-label-sm uppercase text-light-secondary">PUBLIKASI &amp; MITRA</span>
                        <h3 class="font-headline text-title-lg text-light-on-surface">Hubungan Masyarakat &amp; Kemitraan</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant">Liputan media, publikasi jurnal seni, dan kolaborasi antar-lembaga.</p>
                    </div>
                    <a href="mailto:humas@juwuu.ac.id" class="shrink-0 inline-flex items-center justify-center px-gutter-md py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-mono text-label-md hover:bg-light-secondary transition-colors">
                        humas@juwuu.ac.id
                    </a>
                </div>
            </div>

            <div class="bg-light-tertiary-container text-light-on-tertiary-container border border-light-outline-variant rounded-sm p-gutter-lg flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                <div>
                    <h3 class="font-title text-title-md">Agenda &amp; Pengumuman Terkini</h3>
                    <p class="font-body text-body-md text-light-on-tertiary-container">Lihat jadwal pameran yang sedang berlangsung dan edaran resmi terbaru.</p>
                </div>
                <div class="flex flex-wrap gap-gutter-sm shrink-0">
                    <a href="{{ route('exhibitions.index') }}" class="px-gutter-md py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-label text-label-md hover:bg-light-secondary transition-colors">
                        Agenda Pameran
                    </a>
                    <a href="{{ route('announcements.index') }}" class="px-gutter-md py-gutter-sm bg-light-surface-container-lowest text-light-primary border border-light-outline-variant rounded-sm font-label text-label-md hover:border-light-primary transition-colors">
                        Pengumuman
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
