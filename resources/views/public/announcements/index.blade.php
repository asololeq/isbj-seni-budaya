@extends('layouts.app', ['title' => 'Pengumuman Akademik — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Akademik & Administrasi</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Pengumuman</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Edaran resmi mengenai kegiatan akademik, panggilan terbuka pameran, jadwal kampus, serta pengumuman institusi JUWUU.
        </p>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Form Pencarian -->
        <form method="GET" action="{{ route('announcements.index') }}" class="flex flex-col sm:flex-row gap-3 pb-8 border-b border-slate-200">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengumuman resmi..."
                class="flex-1 px-4 py-3 text-sm bg-white border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            <div class="flex gap-2">
                <button type="submit" class="px-6 py-3 bg-[#142744] text-white text-xs font-bold uppercase tracking-widest rounded-sm hover:bg-[#30628C] transition-colors">
                    Cari Pengumuman
                </button>
                @if(request('search'))
                    <a href="{{ route('announcements.index') }}" class="px-4 py-3 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider text-[#142744] rounded-sm hover:bg-[#F2F4F6]">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if($announcements->isNotEmpty())
            <div class="space-y-5">
                @foreach($announcements as $ann)
                    <article class="border border-slate-200 p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6 hover:border-[#142744] transition-colors bg-[#F8FAFC] group">
                        <div class="space-y-2 max-w-3xl">
                            <div class="flex flex-wrap items-center gap-3 text-xs font-mono">
                                <span class="bg-[#F5E5D9] text-[#221A13] px-2.5 py-1 uppercase tracking-wider font-bold">Edaran Resmi</span>
                                <span class="text-slate-500">{{ ($ann->published_at ?? $ann->created_at)->format('d M Y') }}</span>
                                @if($ann->attachment_url)
                                    <span class="text-[#30628C] font-semibold">&bull; Lampiran Tersedia</span>
                                @endif
                            </div>
                            <h2 class="text-xl font-bold text-[#142744] group-hover:text-[#30628C] transition-colors">
                                <a href="{{ route('announcements.show', $ann->slug) }}">{{ $ann->title }}</a>
                            </h2>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-2">
                                {{ \Illuminate\Support\Str::limit($ann->content, 180) }}
                            </p>
                        </div>
                        <div class="shrink-0">
                            <a href="{{ route('announcements.show', $ann->slug) }}" class="inline-flex items-center text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#30628C] transition-colors">
                                Lihat Detail &rarr;
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($announcements->hasPages())
                <div class="pt-6">
                    {{ $announcements->links() }}
                </div>
            @endif
        @else
            <x-empty-state
                title="Pengumuman Tidak Ditemukan"
                message="{{ request('search') ? 'Tidak ada pengumuman yang sesuai dengan pencarian Anda.' : 'Saat ini belum ada pengumuman resmi yang dipublikasikan.' }}"
            />
        @endif
    </div>
</section>
@endsection
