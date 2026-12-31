@extends('layouts.app', ['title' => 'Fasilitas Kampus — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Infrastruktur Kampus</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Fasilitas & Studio</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Fasilitas studio mandiri, laboratorium kreatif, galeri pameran, dan ruang eksperimen artistik untuk mendukung penciptaan karya civitas akademika JUWUU.
        </p>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($facilities->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($facilities as $fac)
                    <article class="border border-slate-200 bg-[#F8FAFC] flex flex-col justify-between hover:border-[#142744] transition-colors overflow-hidden">
                        <div>
                            @if($fac->image_url)
                                <div class="aspect-[16/10] bg-slate-200 overflow-hidden border-b border-slate-200">
                                    <img src="{{ $fac->image_url }}" alt="{{ $fac->name }}" class="w-full h-full object-cover">
                                </div>
                            @endif
                            <div class="p-8">
                                <span class="text-[10px] font-mono uppercase tracking-widest text-[#142744] bg-[#DCEEFF] px-2.5 py-1 inline-block mb-4 font-bold">
                                    Sarana & Studio
                                </span>
                                <h2 class="text-2xl font-bold text-[#142744] mb-3">{{ $fac->name }}</h2>
                                @if($fac->description)
                                    <p class="text-xs text-slate-600 leading-relaxed mb-3">{{ $fac->description }}</p>
                                @endif
                                @if($fac->content)
                                    <div class="text-xs text-slate-600 leading-relaxed border-t border-slate-200 pt-3 mt-3">
                                        {!! nl2br(e(\Illuminate\Support\Str::limit($fac->content, 240))) !!}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="px-8 py-4 border-t border-slate-200 text-[11px] text-slate-500 font-mono bg-white">
                            Institut Seni dan Budaya Juwuu
                        </div>
                    </article>
                @endforeach
            </div>

            @if($facilities->hasPages())
                <div class="mt-12">
                    {{ $facilities->links() }}
                </div>
            @endif
        @else
            <x-empty-state title="Data Fasilitas Belum Tersedia" message="Daftar fasilitas dan studio kampus sedang diperbarui oleh pengelola." />
        @endif
    </div>
</section>
@endsection
