@extends('layouts.admin', [
    'title' => 'Dashboard Pengelola',
    'eyebrow' => 'Ringkasan Portal',
    'heading' => 'Dashboard Utama',
    'subheading' => 'Selamat datang, ' . auth()->user()->name . '. Kelola publikasi, karya seni, dan informasi resmi JUWUU.'
])

@section('content')
<!-- Statistik Ringkas -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <a href="{{ route('admin.news.index') }}" class="bg-white border border-[#C5C6CE] hover:border-[#142744] p-5 rounded-sm transition-colors group">
        <span class="text-[11px] font-mono uppercase tracking-widest text-[#30628C] block">Berita Kampus</span>
        <p class="text-3xl font-bold text-[#142744] mt-2 font-mono">{{ $stats['news'] ?? 0 }}</p>
        <p class="text-xs text-[#44474D] mt-1">{{ $stats['news_published'] ?? 0 }} terbit &bull; Kelola &rarr;</p>
    </a>

    <a href="{{ route('admin.announcements.index') }}" class="bg-white border border-[#C5C6CE] hover:border-[#142744] p-5 rounded-sm transition-colors group">
        <span class="text-[11px] font-mono uppercase tracking-widest text-[#30628C] block">Pengumuman</span>
        <p class="text-3xl font-bold text-[#142744] mt-2 font-mono">{{ $stats['announcements'] ?? 0 }}</p>
        <p class="text-xs text-[#44474D] mt-1">{{ $stats['announcements_published'] ?? 0 }} terbit &bull; Kelola &rarr;</p>
    </a>

    <a href="{{ route('admin.artworks.index') }}" class="bg-white border border-[#C5C6CE] hover:border-[#142744] p-5 rounded-sm transition-colors group">
        <span class="text-[11px] font-mono uppercase tracking-widest text-[#30628C] block">Galeri Karya</span>
        <p class="text-3xl font-bold text-[#142744] mt-2 font-mono">{{ $stats['artworks'] ?? 0 }}</p>
        <p class="text-xs text-[#44474D] mt-1">{{ $stats['artworks_published'] ?? 0 }} terbit &bull; Kelola &rarr;</p>
    </a>

    <a href="{{ route('admin.exhibitions.index') }}" class="bg-white border border-[#C5C6CE] hover:border-[#142744] p-5 rounded-sm transition-colors group">
        <span class="text-[11px] font-mono uppercase tracking-widest text-[#30628C] block">Agenda Pameran</span>
        <p class="text-3xl font-bold text-[#142744] mt-2 font-mono">{{ $stats['exhibitions'] ?? 0 }}</p>
        <p class="text-xs text-[#44474D] mt-1">{{ $stats['exhibitions_published'] ?? 0 }} terbit &bull; Kelola &rarr;</p>
    </a>
</div>

@if(auth()->user()->isAdmin())
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('admin.study-programs.index') }}" class="bg-[#DCEEFF]/50 border border-[#C5C6CE] hover:border-[#142744] p-5 rounded-sm transition-colors">
            <span class="text-[11px] font-mono uppercase tracking-widest text-[#142744] block">Program Studi</span>
            <p class="text-2xl font-bold text-[#142744] mt-1 font-mono">{{ $stats['study_programs'] ?? 0 }}</p>
            <p class="text-xs text-[#44474D] mt-1">Kelola kurikulum & prodi &rarr;</p>
        </a>

        <a href="{{ route('admin.facilities.index') }}" class="bg-[#DCEEFF]/50 border border-[#C5C6CE] hover:border-[#142744] p-5 rounded-sm transition-colors">
            <span class="text-[11px] font-mono uppercase tracking-widest text-[#142744] block">Fasilitas Kampus</span>
            <p class="text-2xl font-bold text-[#142744] mt-1 font-mono">{{ $stats['facilities'] ?? 0 }}</p>
            <p class="text-xs text-[#44474D] mt-1">Kelola studio & fasilitas &rarr;</p>
        </a>

        <a href="{{ route('admin.users.index') }}" class="bg-[#F5E5D9]/60 border border-[#C5C6CE] hover:border-[#142744] p-5 rounded-sm transition-colors">
            <span class="text-[11px] font-mono uppercase tracking-widest text-[#142744] block">Manajemen Pengguna</span>
            <p class="text-2xl font-bold text-[#142744] mt-1 font-mono">{{ $stats['users'] ?? 0 }}</p>
            <p class="text-xs text-[#44474D] mt-1">Kelola akun Admin & Editor &rarr;</p>
        </a>
    </div>
@endif

<!-- Aksi Cepat & Aktivitas Terbaru -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Berita Terbaru -->
    <div class="bg-white border border-[#C5C6CE] rounded-sm p-6">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-[#C5C6CE]">
            <div>
                <h2 class="text-base font-bold text-[#142744]">Berita Terbaru</h2>
                <p class="text-xs text-[#44474D]">Publikasi warta kampus terkini</p>
            </div>
            <a href="{{ route('admin.news.create') }}" class="px-3 py-1.5 bg-[#142744] text-white text-xs font-medium rounded-sm hover:bg-[#30628C] transition-colors">
                + Berita Baru
            </a>
        </div>

        <div class="divide-y divide-[#ECEEF0]">
            @forelse($latestNews ?? [] as $item)
                <div class="py-3 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-[#142744] truncate">{{ $item->title }}</p>
                        <p class="text-xs text-[#44474D] font-mono">
                            {{ $item->created_at->format('d M Y') }} &bull;
                            <span class="{{ $item->status === 'published' ? 'text-[#30628C]' : 'text-amber-700' }} uppercase">{{ $item->status }}</span>
                        </p>
                    </div>
                    <a href="{{ route('admin.news.edit', $item) }}" class="text-xs font-semibold text-[#142744] hover:text-[#30628C] shrink-0">Edit</a>
                </div>
            @empty
                <p class="text-xs text-[#44474D] py-4">Belum ada data berita.</p>
            @endforelse
        </div>
    </div>

    <!-- Karya Terbaru -->
    <div class="bg-white border border-[#C5C6CE] rounded-sm p-6">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-[#C5C6CE]">
            <div>
                <h2 class="text-base font-bold text-[#142744]">Galeri Karya Terbaru</h2>
                <p class="text-xs text-[#44474D]">Koleksi karya seni yang baru diunggah</p>
            </div>
            <a href="{{ route('admin.artworks.create') }}" class="px-3 py-1.5 bg-[#142744] text-white text-xs font-medium rounded-sm hover:bg-[#30628C] transition-colors">
                + Upload Karya
            </a>
        </div>

        <div class="divide-y divide-[#ECEEF0]">
            @forelse($latestArtworks ?? [] as $art)
                <div class="py-3 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        @if($art->image_url)
                            <img src="{{ $art->image_url }}" alt="{{ $art->title }}" class="w-10 h-10 object-cover rounded-sm border border-[#C5C6CE] shrink-0">
                        @endif
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-[#142744] truncate">{{ $art->title }}</p>
                            <p class="text-xs text-[#44474D] truncate">{{ $art->artist_name }} &bull; {{ $art->category }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.artworks.edit', $art) }}" class="text-xs font-semibold text-[#142744] hover:text-[#30628C] shrink-0">Edit</a>
                </div>
            @empty
                <p class="text-xs text-[#44474D] py-4">Belum ada data karya.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
