@extends('layouts.app', ['title' => 'Pengumuman Akademik — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Akademik & Administrasi</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Pengumuman</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Informasi resmi mengenai pendaftaran mahasiswa baru, jadwal akademik, registrasi ulang, serta pengumuman penting lainnya.
        </p>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="space-y-6">
            @foreach([
                ['title' => 'Penerimaan Mahasiswa Baru Jalur Prestasi Seni 2026 Resmi Dibuka', 'date' => '02 Januari 2026', 'category' => 'PMB 2026', 'slug' => 'penerimaan-mahasiswa-baru-2026'],
                ['title' => 'Jadwal Pengisian Kartu Rencana Studi (KRS) Semester Genap 2025/2026', 'date' => '20 Desember 2025', 'category' => 'Akademik', 'slug' => 'jadwal-pengisian-krs-semester-genap'],
                ['title' => 'Ketentuan Pengajuan Judul Tugas Akhir & Sidang Semester Genap', 'date' => '10 Desember 2025', 'category' => 'Kelulusan', 'slug' => 'ketentuan-pengajuan-judul-tugas-akhir']
            ] as $ann)
                <div class="border border-slate-200 p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between hover:border-[#142744] transition-colors bg-[#F8FAFC] group">
                    <div class="space-y-2 mb-4 md:mb-0">
                        <div class="flex items-center space-x-3 text-xs font-mono">
                            <span class="bg-[#142744] text-white px-2.5 py-1 uppercase tracking-wider font-bold">{{ $ann['category'] }}</span>
                            <span class="text-slate-400">{{ $ann['date'] }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-[#142744] group-hover:text-[#8AB9E8] transition-colors">
                            <a href="{{ route('announcements.show', $ann['slug']) }}">{{ $ann['title'] }}</a>
                        </h3>
                    </div>
                    <div>
                        <a href="{{ route('announcements.show', $ann['slug']) }}" class="inline-flex items-center text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#8AB9E8] transition-colors">
                            Lihat Detail &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
