@extends('layouts.app', ['title' => 'Program Studi — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Akademik</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Program Studi</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Pilihan program studi di bidang seni rupa, desain, kriya, media baru, dan seni pertunjukan yang dirancang untuk membentuk kreator profesional masa depan.
        </p>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($programs->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($programs as $prodi)
                    <article class="border border-slate-200 flex flex-col justify-between hover:border-[#142744] transition-colors group bg-[#F8FAFC] overflow-hidden">
                        <div>
                            @if($prodi->image_url)
                                <a href="{{ route('study-programs.show', $prodi->slug) }}" class="block aspect-[16/10] bg-slate-200 overflow-hidden border-b border-slate-200">
                                    <img src="{{ $prodi->image_url }}" alt="{{ $prodi->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </a>
                            @endif
                            <div class="p-8">
                                <span class="text-[10px] font-mono uppercase tracking-widest bg-[#142744] text-white px-2.5 py-1 inline-block mb-4">
                                    Program Akademik
                                </span>
                                <h2 class="text-2xl font-bold text-[#142744] mb-3 group-hover:text-[#30628C] transition-colors">
                                    <a href="{{ route('study-programs.show', $prodi->slug) }}">{{ $prodi->name }}</a>
                                </h2>
                                <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                                    {{ $prodi->description ?: \Illuminate\Support\Str::limit($prodi->content, 160) }}
                                </p>
                            </div>
                        </div>
                        <div class="px-8 pb-8">
                            <a href="{{ route('study-programs.show', $prodi->slug) }}" class="inline-flex items-center text-xs font-bold uppercase tracking-widest text-[#142744] hover:text-[#30628C] transition-colors group">
                                Lihat Kurikulum & Detail
                                <svg class="ml-2 w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($programs->hasPages())
                <div class="mt-12">
                    {{ $programs->links() }}
                </div>
            @endif
        @else
            <x-empty-state title="Program Studi Belum Tersedia" message="Informasi program studi sedang diperbarui oleh bagian akademik." />
        @endif
    </div>
</section>
@endsection
