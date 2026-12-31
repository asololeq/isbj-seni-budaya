@extends('layouts.admin', [
    'title' => 'Kelola Galeri Karya',
    'eyebrow' => 'Koleksi Kuratorial',
    'heading' => 'Galeri Karya Seni',
    'subheading' => 'Unggah dan kelola karya seni civitas akademika JUWUU.'
])

@section('actions')
    <a href="{{ route('admin.artworks.create') }}" class="px-4 py-2.5 bg-[#142744] text-white text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">
        + Upload Karya
    </a>
@endsection

@section('content')
<div class="bg-white border border-[#C5C6CE] rounded-sm">
    <form method="GET" action="{{ route('admin.artworks.index') }}" class="p-4 border-b border-[#C5C6CE] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau kreator..."
            class="lg:col-span-2 px-3 py-2 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
        <select name="category" class="px-3 py-2 text-sm border border-[#C5C6CE] rounded-sm bg-white focus:border-[#142744] focus:outline-none">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <select name="status" class="px-3 py-2 text-sm border border-[#C5C6CE] rounded-sm bg-white focus:border-[#142744] focus:outline-none">
            <option value="">Semua Status</option>
            <option value="published" @selected(request('status') === 'published')>Terbit</option>
            <option value="draft" @selected(request('status') === 'draft')>Draf</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 px-4 py-2 bg-[#142744] text-white text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">Filter</button>
            @if(request()->hasAny(['search', 'category', 'medium', 'status']))
                <a href="{{ route('admin.artworks.index') }}" class="px-3 py-2 border border-[#C5C6CE] text-xs font-medium rounded-sm hover:bg-[#F2F4F6]">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#C5C6CE] bg-[#F8FAFC] text-[11px] font-mono uppercase tracking-wider text-[#44474D]">
                    <th class="py-3 px-4">Karya</th>
                    <th class="py-3 px-4">Kreator</th>
                    <th class="py-3 px-4">Kategori & Media</th>
                    <th class="py-3 px-4">Tahun</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#ECEEF0] text-sm">
                @forelse($artworks as $art)
                    <tr class="hover:bg-[#F8FAFC]">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                @if($art->image_url)
                                    <img src="{{ $art->image_url }}" alt="{{ $art->title }}" class="w-12 h-12 object-cover rounded-sm border border-[#C5C6CE] shrink-0">
                                @endif
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-[#142744] truncate max-w-xs">{{ $art->title }}</p>
                                        @if($art->is_featured)
                                            <span class="px-1.5 py-0.5 text-[10px] font-mono uppercase bg-[#F5E5D9] text-[#221A13] rounded-sm shrink-0">Unggulan</span>
                                        @endif
                                    </div>
                                    <p class="text-xs font-mono text-[#44474D] truncate max-w-xs">/{{ $art->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-xs font-medium text-[#142744]">{{ $art->artist_name }}</td>
                        <td class="py-3.5 px-4 text-xs text-[#44474D]">
                            <span class="font-semibold text-[#30628C] block">{{ $art->category }}</span>
                            <span>{{ $art->medium ?? '-' }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-xs font-mono text-[#44474D]">{{ $art->year ?? '-' }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 text-[11px] font-mono uppercase rounded-sm font-medium {{ $art->status === 'published' ? 'bg-[#DCEEFF] text-[#142744]' : 'bg-[#ECEEF0] text-[#44474D]' }}">
                                {{ $art->status === 'published' ? 'Terbit' : 'Draf' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-3">
                                <a href="{{ route('admin.artworks.edit', $art) }}" class="text-xs font-semibold text-[#142744] hover:text-[#30628C]">Edit</a>
                                <form method="POST" action="{{ route('admin.artworks.destroy', $art) }}" onsubmit="return confirm('Hapus karya seni ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-[#BA1A1A] hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 px-4 text-center text-sm text-[#44474D]">Belum ada karya seni yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($artworks->hasPages())
        <div class="p-4 border-t border-[#C5C6CE]">
            {{ $artworks->links() }}
        </div>
    @endif
</div>
@endsection
