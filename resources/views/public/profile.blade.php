@extends('layouts.app', ['title' => 'Profil Institusi — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin pt-section pb-gutter-xl border-b border-light-outline-variant">
    <div class="max-w-3xl flex flex-col gap-gutter-md">
        <span class="font-mono text-label-sm uppercase text-light-secondary">TENTANG ISBJ</span>
        <h1 class="font-display text-display-md-mobile lg:text-display-md text-light-on-surface text-balance">Profil &amp; Sejarah Institusi</h1>
        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
            Institut Seni dan Budaya Juwuu (JUWUU) didirikan sebagai ruang akademik seni kontemporer yang menyatukan riset kebudayaan Nusantara dengan eksperimentasi medium masa depan.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
        <div class="lg:col-span-8 flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-md">
                <span class="font-mono text-label-sm uppercase text-light-secondary">SEJARAH SINGKAT</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Laboratorium Penciptaan &amp; Pemikiran Kritis</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Berdiri sebagai pusat pendidikan tinggi seni dan kebudayaan kontemporer, Institut Seni dan Budaya Juwuu (ISBJ / JUWUU) lahir dari kebutuhan akan institusi yang mampu merespons perubahan teknologi serta ekosistem sosial melalui praktik artistik. Sejak awal berdirinya, JUWUU berkomitmen menjadi ruang eksperimen lintas studio yang terbuka dan terkurasi.
                </p>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Dengan kurikulum yang mengintegrasikan teori kritis, praktik studio fisik, serta laboratorium media baru, JUWUU membentuk seniman, perancang, kurator, dan peneliti budaya yang berakar pada ingatan kultural.
                </p>
            </div>

            <div class="pt-gutter-xl border-t border-light-outline-variant flex flex-col gap-gutter-lg">
                <div class="bg-light-primary-container text-light-on-primary-container p-gutter-lg lg:p-gutter-xl rounded-sm border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <span class="font-mono text-label-sm uppercase text-light-secondary">VISI INSTITUSI</span>
                    <p class="font-headline text-title-lg text-light-on-primary-container">
                        Menjadi rujukan utama pendidikan seni kontemporer dan riset budaya yang kritis terhadap materialitas, teknologi, dan ekosistem sosial.
                    </p>
                </div>

                <div class="flex flex-col gap-gutter-md">
                    <span class="font-mono text-label-sm uppercase text-light-secondary">MISI UTAMA</span>
                    <ul class="flex flex-col divide-y divide-light-outline-variant border-y border-light-outline-variant">
                        <li class="py-gutter-md flex items-baseline gap-gutter-lg">
                            <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">01</span>
                            <span class="font-body text-body-md text-light-on-surface">Menyelenggarakan pendidikan seni berbasis studio, riset lapangan, dan wacana kuratorial terbuka.</span>
                        </li>
                        <li class="py-gutter-md flex items-baseline gap-gutter-lg">
                            <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">02</span>
                            <span class="font-body text-body-md text-light-on-surface">Mengarsipkan dan mendistribusikan karya mahasiswa serta dosen melalui galeri publik dan pameran berkala.</span>
                        </li>
                        <li class="py-gutter-md flex items-baseline gap-gutter-lg">
                            <span class="font-mono text-label-sm text-light-on-surface-variant tabular-nums">03</span>
                            <span class="font-body text-body-md text-light-on-surface">Membangun jejaring kolaborasi antar-seniman, kurator, dan komunitas budaya lokal maupun internasional.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <aside class="lg:col-span-4 bg-light-surface-container-lowest border border-light-outline-variant rounded-sm p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
            <span class="font-mono text-label-sm uppercase text-light-secondary">DATA AKADEMIK AKTIF</span>
            <ul class="flex flex-col divide-y divide-light-outline-variant border-y border-light-outline-variant">
                <li class="py-gutter-md flex justify-between gap-gutter-md">
                    <span class="font-body text-body-md text-light-on-surface-variant">Program Studi</span>
                    <span class="font-mono text-body-md font-semibold text-light-on-surface tabular-nums">{{ $studyProgramsCount }} Program</span>
                </li>
                <li class="py-gutter-md flex justify-between gap-gutter-md">
                    <span class="font-body text-body-md text-light-on-surface-variant">Fasilitas Studio</span>
                    <span class="font-mono text-body-md font-semibold text-light-on-surface tabular-nums">{{ $facilitiesCount }} Fasilitas</span>
                </li>
                <li class="py-gutter-md flex justify-between gap-gutter-md">
                    <span class="font-body text-body-md text-light-on-surface-variant">Arsip Karya Terbit</span>
                    <span class="font-mono text-body-md font-semibold text-light-on-surface tabular-nums">{{ $artworksCount }} Karya</span>
                </li>
            </ul>

            <div class="flex flex-col gap-gutter-sm">
                <a href="{{ route('study-programs.index') }}" class="w-full inline-flex items-center justify-center px-gutter-lg py-gutter-sm bg-light-primary text-light-on-primary rounded-sm font-label text-label-lg hover:bg-light-secondary transition-colors">
                    Lihat Program Studi
                </a>
                <a href="{{ route('facilities.index') }}" class="w-full inline-flex items-center justify-center px-gutter-lg py-gutter-sm bg-light-surface text-light-primary border border-light-outline-variant rounded-sm font-label text-label-lg hover:bg-light-primary-container hover:border-light-primary transition-colors">
                    Jelajahi Fasilitas
                </a>
            </div>
        </aside>
    </div>
</section>
@endsection
