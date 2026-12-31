@extends('layouts.app', ['title' => 'Galeri Karya — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Koleksi Kuratorial</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Galeri Karya</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Arsip karya seni rupa, instalasi, media baru, desain, dan kriya ciptaan civitas akademika Institut Seni dan Budaya Juwuu.
        </p>
    </div>
</section>

<section class="py-20 bg-white" x-data="{ expandedArtwork: null }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Filter Kategori Chip + Form Media & Pencarian -->
        <div class="space-y-6 pb-8 border-b border-slate-200">
            @if($categories->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="text-xs font-mono uppercase tracking-widest text-slate-500 mr-2">Kategori:</span>
                    <a href="{{ route('artworks.index', array_filter(['medium' => request('medium'), 'search' => request('search')])) }}"
                        class="px-4 py-1.5 text-xs font-medium rounded-full border transition-colors {{ !request('category') ? 'bg-[#142744] text-white border-[#142744]' : 'bg-white text-[#142744] border-[#C5C6CE] hover:bg-[#DCEEFF]' }}">
                        Semua
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('artworks.index', array_filter(['category' => $cat, 'medium' => request('medium'), 'search' => request('search')])) }}"
                            class="px-4 py-1.5 text-xs font-medium rounded-full border transition-colors {{ request('category') === $cat ? 'bg-[#142744] text-white border-[#142744]' : 'bg-white text-[#142744] border-[#C5C6CE] hover:bg-[#DCEEFF]' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            @endif

            <form method="GET" action="{{ route('artworks.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul karya atau nama kreator..."
                    class="sm:col-span-6 px-4 py-2.5 text-sm bg-white border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
                <select name="medium" class="sm:col-span-4 px-3 py-2.5 text-sm bg-white border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
                    <option value="">Semua Media / Material</option>
                    @foreach($mediums as $med)
                        <option value="{{ $med }}" @selected(request('medium') === $med)>{{ $med }}</option>
                    @endforeach
                </select>
                <div class="sm:col-span-2 flex gap-2">
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-[#142744] text-white text-xs font-bold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">
                        Filter
                    </button>
                    @if(request()->hasAny(['category', 'medium', 'search']))
                        <a href="{{ route('artworks.index') }}" class="px-3 py-2.5 border border-[#C5C6CE] text-xs font-semibold rounded-sm hover:bg-[#F2F4F6] flex items-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Daftar Karya Grid -->
        @if($artworks->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($artworks as $art)
                    <article class="border border-slate-200 bg-[#F8FAFC] overflow-hidden group flex flex-col justify-between">
                        <div>
                            <a href="{{ route('artworks.show', $art->slug) }}" class="block aspect-[4/3] bg-slate-200 relative overflow-hidden border-b border-slate-200">
                                @if($art->image_url)
                                    <img src="{{ $art->image_url }}" alt="{{ $art->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                                <div class="absolute top-3 left-3 bg-[#142744] text-white text-[10px] font-mono px-2.5 py-1 uppercase tracking-widest">
                                    {{ $art->category }}
                                </div>
                            </a>
                            <div class="p-6 space-y-2.5">
                                <div class="flex items-center justify-between text-xs text-slate-500 font-mono">
                                    <span>{{ $art->year ?? '-' }}</span>
                                    <span class="text-[#142744] font-bold">{{ $art->artist_name }}</span>
                                </div>
                                <h2 class="text-2xl font-bold text-[#142744] group-hover:text-[#30628C] transition-colors">
                                    <a href="{{ route('artworks.show', $art->slug) }}">{{ $art->title }}</a>
                                </h2>
                                @if($art->medium)
                                    <p class="text-xs text-slate-500 font-mono">Media: {{ $art->medium }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="px-6 pb-6 pt-4 flex items-center justify-between border-t border-slate-200">
                            <a href="{{ route('artworks.show', $art->slug) }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#30628C] transition-colors">
                                Halaman Detail &rarr;
                            </a>
                            <button type="button" @click="expandedArtwork = expandedArtwork === {{ $art->id }} ? null : {{ $art->id }}" class="text-xs font-mono text-slate-500 hover:text-[#142744]">
                                <span x-text="expandedArtwork === {{ $art->id }} ? 'Tutup' : 'Perluas View'">Perluas View</span>
                            </button>
                        </div>

                        <!-- Expandable View Box (Only one expanded at a time) -->
                        <div x-show="expandedArtwork === {{ $art->id }}" x-cloak x-transition class="bg-[#142744] text-white p-6 space-y-3 border-t border-white/10">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-mono uppercase tracking-widest text-[#8AB9E8]">Catatan Kuratorial</span>
                                <button type="button" @click="expandedArtwork = null" class="text-[11px] font-mono text-slate-300 hover:text-white">Tutup &times;</button>
                            </div>
                            <p class="text-xs text-slate-200 leading-relaxed">
                                {{ $art->description ?: 'Karya seni oleh ' . $art->artist_name . ' dalam kategori ' . $art->category . '.' }}
                            </p>
                            <a href="{{ route('artworks.show', $art->slug) }}" class="inline-block text-xs font-bold text-[#F5E5D9] hover:underline pt-1">
                                Buka Halaman Lengkap Karya &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($artworks->hasPages())
                <div class="pt-6">
                    {{ $artworks->links() }}
                </div>
            @endif
        @else
            <x-empty-state
                title="Karya Tidak Ditemukan"
                message="{{ request()->hasAny(['category', 'medium', 'search']) ? 'Tidak ada karya yang sesuai dengan filter atau pencarian yang dipilih.' : 'Belum ada karya seni yang dipublikasikan pada galeri.' }}"
            />
        @endif
    </div>
</section>
@endsection
