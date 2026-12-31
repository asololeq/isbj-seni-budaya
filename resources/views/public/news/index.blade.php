@extends('layouts.app', ['title' => 'Berita & Warta — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Warta & Publikasi</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Berita Kampus</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Informasi kegiatan akademik, pencapaian mahasiswa, riset seni, serta liputan terkini dari civitas akademika JUWUU.
        </p>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Form Pencarian -->
        <form method="GET" action="{{ route('news.index') }}" class="flex flex-col sm:flex-row gap-3 pb-8 border-b border-slate-200">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau topik berita..."
                class="flex-1 px-4 py-3 text-sm bg-white border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            <div class="flex gap-2">
                <button type="submit" class="px-6 py-3 bg-[#142744] text-white text-xs font-bold uppercase tracking-widest rounded-sm hover:bg-[#30628C] transition-colors">
                    Cari Berita
                </button>
                @if(request('search'))
                    <a href="{{ route('news.index') }}" class="px-4 py-3 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider text-[#142744] rounded-sm hover:bg-[#F2F4F6]">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if($news->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($news as $item)
                    <article class="border border-slate-200 flex flex-col justify-between group hover:border-[#142744] transition-colors bg-[#F8FAFC] overflow-hidden">
                        <div>
                            @if($item->image_url)
                                <a href="{{ route('news.show', $item->slug) }}" class="block aspect-[16/10] bg-slate-200 overflow-hidden border-b border-slate-200">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </a>
                            @endif
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-3 text-xs font-mono">
                                    <span class="text-[#30628C] font-bold uppercase tracking-wider">Warta Kampus</span>
                                    <span class="text-slate-500">{{ ($item->published_at ?? $item->created_at)->format('d M Y') }}</span>
                                </div>
                                <h2 class="text-xl font-bold text-[#142744] group-hover:text-[#30628C] transition-colors mb-3">
                                    <a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a>
                                </h2>
                                <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                                    {{ $item->excerpt ?: \Illuminate\Support\Str::limit($item->content, 150) }}
                                </p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-2 flex items-center justify-between">
                            <a href="{{ route('news.show', $item->slug) }}" class="text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#30628C] transition-colors">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($news->hasPages())
                <div class="pt-6">
                    {{ $news->links() }}
                </div>
            @endif
        @else
            <x-empty-state
                title="Berita Tidak Ditemukan"
                message="{{ request('search') ? 'Tidak ada berita yang cocok dengan kata kunci pencarian Anda.' : 'Saat ini belum ada berita yang dipublikasikan.' }}"
            />
        @endif
    </div>
</section>
@endsection
