<footer class="bg-light-primary text-light-on-primary border-t border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl pb-gutter-xl border-b border-light-secondary">
            <!-- Brand & Alamat -->
            <div class="md:col-span-5 flex flex-col gap-gutter-md">
                <a href="{{ route('home') }}" class="font-display text-headline-md text-light-on-primary w-fit">
                    JUWUU
                </a>
                <p class="font-body text-body-md text-light-primary-container max-w-sm">
                    Institut Seni dan Budaya Juwuu (ISBJ) — Jl. Seniman Raya No. 42, Kompleks Kesenian Kontemporer, Kota Juwuu, Indonesia.
                </p>
            </div>

            <!-- Navigasi Utama -->
            <div class="md:col-span-4 flex flex-col gap-gutter-sm">
                <span class="font-mono text-label-sm uppercase text-light-secondary-container">NAVIGASI</span>
                <div class="grid grid-cols-2 gap-x-gutter-md gap-y-gutter-sm">
                    <a href="{{ route('profile') }}" class="font-body text-body-md text-light-on-primary hover:text-light-secondary-container transition-colors">Profil Institusi</a>
                    <a href="{{ route('news.index') }}" class="font-body text-body-md text-light-on-primary hover:text-light-secondary-container transition-colors">Berita Kampus</a>
                    <a href="{{ route('study-programs.index') }}" class="font-body text-body-md text-light-on-primary hover:text-light-secondary-container transition-colors">Program Studi</a>
                    <a href="{{ route('announcements.index') }}" class="font-body text-body-md text-light-on-primary hover:text-light-secondary-container transition-colors">Pengumuman</a>
                    <a href="{{ route('artworks.index') }}" class="font-body text-body-md text-light-on-primary hover:text-light-secondary-container transition-colors">Galeri Karya</a>
                    <a href="{{ route('facilities.index') }}" class="font-body text-body-md text-light-on-primary hover:text-light-secondary-container transition-colors">Fasilitas Studio</a>
                    <a href="{{ route('exhibitions.index') }}" class="font-body text-body-md text-light-on-primary hover:text-light-secondary-container transition-colors">Agenda Pameran</a>
                    <a href="{{ route('contact') }}" class="font-body text-body-md text-light-on-primary hover:text-light-secondary-container transition-colors">Kontak</a>
                </div>
            </div>

            <!-- Korespondensi & Akses Pengelola -->
            <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                <span class="font-mono text-label-sm uppercase text-light-secondary-container">KORESPONDENSI</span>
                <a href="mailto:sekretariat@juwuu.ac.id" class="font-body text-body-md text-light-on-primary hover:text-light-secondary-container transition-colors">sekretariat@juwuu.ac.id</a>
                <span class="font-mono text-body-md text-light-primary-container tabular-nums">(021) 555-JUWUU</span>
                <div class="pt-gutter-sm">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="font-label text-label-md text-light-tertiary-container hover:text-light-secondary-container underline underline-offset-4">
                            Dashboard Pengelola &rarr;
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="font-label text-label-md text-light-primary-container hover:text-light-secondary-container underline underline-offset-4">
                            Login Pengelola &rarr;
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <div class="pt-gutter-lg flex flex-col sm:flex-row items-start sm:items-center justify-between gap-gutter-sm">
            <span class="font-label text-label-md text-light-primary-container">
                &copy; {{ date('Y') }} Institut Seni dan Budaya Juwuu (ISBJ). Seluruh hak cipta dilindungi.
            </span>
            <span class="font-mono text-label-sm uppercase text-light-secondary-container">
                PORTAL AKADEMIK &amp; KURATORIAL
            </span>
        </div>
    </div>
</footer>
