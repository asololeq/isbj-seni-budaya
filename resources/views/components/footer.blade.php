<footer class="bg-[#142744] text-slate-300 border-t border-white/10 pt-16 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 pb-12 border-b border-white/10">
            <!-- Col 1: Brand -->
            <div class="space-y-4 md:col-span-1">
                <a href="{{ route('home') }}" class="inline-block text-2xl font-black tracking-widest uppercase text-white">
                    JUWUU<span class="text-[#F5E5D9]">.</span>
                </a>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Institut Seni dan Budaya Juwuu adalah pusat keunggulan pendidikan tinggi seni, desain, dan kebudayaan kontemporer yang berakar pada nilai estetika masa depan.
                </p>
                <p class="text-xs text-[#8AB9E8] font-mono">
                    Minimalist Futuristic Editorial × Contemporary Art Institution
                </p>
            </div>

            <!-- Col 2: Navigasi Utama -->
            <div>
                <h4 class="text-white text-xs font-bold uppercase tracking-widest mb-4">Navigasi</h4>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ route('profile') }}" class="hover:text-[#8AB9E8] transition-colors">Profil Institusi</a></li>
                    <li><a href="{{ route('study-programs.index') }}" class="hover:text-[#8AB9E8] transition-colors">Program Studi</a></li>
                    <li><a href="{{ route('artworks.index') }}" class="hover:text-[#8AB9E8] transition-colors">Galeri Karya</a></li>
                    <li><a href="{{ route('exhibitions.index') }}" class="hover:text-[#8AB9E8] transition-colors">Agenda Pameran</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="hover:text-[#8AB9E8] transition-colors">Fasilitas Kampus</a></li>
                </ul>
            </div>

            <!-- Col 3: Informasi & Publikasi -->
            <div>
                <h4 class="text-white text-xs font-bold uppercase tracking-widest mb-4">Publikasi</h4>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ route('news.index') }}" class="hover:text-[#8AB9E8] transition-colors">Berita Terbaru</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="hover:text-[#8AB9E8] transition-colors">Pengumuman Akademik</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-[#8AB9E8] transition-colors">Hubungi Kami</a></li>
                    <li>
                        @auth
                            <a href="{{ route('admin.dashboard') }}" class="text-[#F5E5D9] hover:text-[#8AB9E8] transition-colors">Dashboard Pengelola</a>
                        @else
                            <a href="{{ route('login') }}" class="hover:text-[#8AB9E8] transition-colors">Portal Pengelola (Login)</a>
                        @endauth
                    </li>
                </ul>
            </div>

            <!-- Col 4: Kontak Singkat -->
            <div>
                <h4 class="text-white text-xs font-bold uppercase tracking-widest mb-4">Kampus Utama</h4>
                <p class="text-xs text-slate-400 leading-relaxed mb-3">
                    Jl. Seniman Raya No. 42, Kompleks Kesenian Kontemporer, Kota Juwuu, Indonesia.
                </p>
                <p class="text-xs text-slate-300 font-mono mb-1">Email: info@juwuu.ac.id</p>
                <p class="text-xs text-slate-300 font-mono">Telp: (021) 555-JUWUU</p>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} Institut Seni dan Budaya Juwuu (JUWUU.). Hak Cipta Dilindungi.</p>
            <div class="flex space-x-6 mt-4 sm:mt-0">
                <a href="{{ route('contact') }}" class="hover:text-slate-300 transition-colors">Kebijakan Privasi</a>
                <a href="{{ route('contact') }}" class="hover:text-slate-300 transition-colors">Ketentuan Layanan</a>
            </div>
        </div>
    </div>
</footer>
