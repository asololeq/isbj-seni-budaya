@extends('layouts.app', ['title' => 'Profil Institusi — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Tentang JUWUU.</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Profil & Sejarah Institusi</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Institut Seni dan Budaya Juwuu (JUWUU.) didirikan sebagai manifestasi visi kebudayaan masa depan yang menyatukan kearifan lokal Nusantara dengan eksplorasi seni kontemporer global.
        </p>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">
            <div class="lg:col-span-8 space-y-12">
                <div class="space-y-6">
                    <h2 class="text-3xl font-black text-[#142744]">Sejarah Singkat</h2>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                        Berdiri sebagai pusat pendidikan tinggi seni dan kebudayaan kontemporer, Institut Seni dan Budaya Juwuu (ISBJ / JUWUU.) lahir dari kebutuhan akan ruang akademik yang mampu merespons transformasi teknologi dan perubahan sosial melalui medium estetika. Sejak awal berdirinya, JUWUU. berkomitmen menjadi laboratorium eksperimen artistik yang independen dan visioner.
                    </p>
                    <p class="text-slate-600 leading-relaxed text-sm sm:text-base">
                        Dengan kurikulum yang mengintegrasikan teori kritis, praktik studio intensif, dan kolaborasi lintas disiplin, JUWUU. mencetak lulusan perupa, desainer, kurator, dan peneliti budaya yang memiliki daya saing internasional tanpa kehilangan akar identitas kultural.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-8 border-t border-slate-200">
                    <div class="bg-[#F8FAFC] border border-slate-200 p-8 space-y-4">
                        <span class="text-xs font-mono uppercase tracking-widest text-[#30628C] block font-bold">Visi JUWUU.</span>
                        <h3 class="text-xl font-bold text-[#142744]">Pusat Unggulan Global Seni & Kebudayaan Kontemporer</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Menjadi rujukan utama pendidikan seni dan budaya yang berakar pada nilai-nilai humanisme Nusantara dan inovasi artistik masa depan.
                        </p>
                    </div>

                    <div class="bg-[#F8FAFC] border border-slate-200 p-8 space-y-4">
                        <span class="text-xs font-mono uppercase tracking-widest text-[#30628C] block font-bold">Misi JUWUU.</span>
                        <ul class="space-y-3 text-xs text-slate-600 leading-relaxed">
                            <li class="flex items-start">
                                <span class="text-[#142744] font-mono font-bold mr-2">01.</span>
                                Menyelenggarakan pendidikan seni bermutu tinggi yang adaptif terhadap perkembangan medium dan teknologi.
                            </li>
                            <li class="flex items-start">
                                <span class="text-[#142744] font-mono font-bold mr-2">02.</span>
                                Melakukan riset kreatif dan pelestarian warisan budaya melalui pendekatan kuratorial kontemporer.
                            </li>
                            <li class="flex items-start">
                                <span class="text-[#142744] font-mono font-bold mr-2">03.</span>
                                Mengembangkan jejaring pameran, publikasi, dan kolaborasi artistik bersama masyarakat dan mitra internasional.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-8">
                <div class="bg-[#142744] text-white p-8 space-y-6">
                    <h3 class="text-xs font-mono uppercase tracking-widest text-[#8AB9E8]">Ringkasan Akademik JUWUU.</h3>
                    <ul class="space-y-4 text-xs">
                        <li class="border-b border-white/10 pb-3 flex justify-between">
                            <span class="text-slate-300">Program Studi Aktif</span>
                            <span class="font-bold text-white font-mono">{{ $studyProgramsCount }} Program</span>
                        </li>
                        <li class="border-b border-white/10 pb-3 flex justify-between">
                            <span class="text-slate-300">Fasilitas & Studio</span>
                            <span class="font-bold text-white font-mono">{{ $facilitiesCount }} Fasilitas</span>
                        </li>
                        <li class="border-b border-white/10 pb-3 flex justify-between">
                            <span class="text-slate-300">Koleksi Karya Terbit</span>
                            <span class="font-bold text-white font-mono">{{ $artworksCount }} Karya</span>
                        </li>
                        <li class="flex justify-between">
                            <span class="text-slate-300">Kampus Utama</span>
                            <span class="font-bold text-white font-mono">Kota Juwuu</span>
                        </li>
                    </ul>
                    <div class="pt-2 flex flex-col gap-2">
                        <a href="{{ route('study-programs.index') }}" class="block text-center py-2.5 bg-[#F5E5D9] text-[#142744] text-xs font-bold uppercase tracking-widest hover:bg-[#8AB9E8] hover:text-white transition-colors">
                            Lihat Program Studi
                        </a>
                        <a href="{{ route('facilities.index') }}" class="block text-center py-2.5 border border-white/25 text-white text-xs font-bold uppercase tracking-widest hover:bg-white/10 transition-colors">
                            Jelajahi Fasilitas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
