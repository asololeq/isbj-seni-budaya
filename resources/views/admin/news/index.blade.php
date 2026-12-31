@extends('layouts.admin', [
    'title' => 'Kelola Berita',
    'eyebrow' => 'Publikasi & Warta',
    'heading' => 'Berita Kampus',
    'subheading' => 'Kelola artikel berita, liputan kegiatan, dan status publikasi.'
])

@section('actions')
    <a href="{{ route('admin.news.create') }}" class="px-4 py-2.5 bg-[#142744] text-white text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">
        + Tambah Berita
    </a>
@endsection

@section('content')
<div class="bg-white border border-[#C5C6CE] rounded-sm">
    <!-- Filter & Search -->
    <form method="GET" action="{{ route('admin.news.index') }}" class="p-4 border-b border-[#C5C6CE] flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul berita..."
            class="flex-1 px-3 py-2 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
        <select name="status" class="px-3 py-2 text-sm border border-[#C5C6CE] rounded-sm bg-white focus:border-[#142744] focus:outline-none">
            <option value="">Semua Status</option>
            <option value="published" @selected(request('status') === 'published')>Terbit (Published)</option>
            <option value="draft" @selected(request('status') === 'draft')>Draf (Draft)</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-[#142744] text-white text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.news.index') }}" class="px-3 py-2 border border-[#C5C6CE] text-xs font-medium rounded-sm hover:bg-[#F2F4F6]">Reset</a>
            @endif
        </div>
    </form>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#C5C6CE] bg-[#F8FAFC] text-[11px] font-mono uppercase tracking-wider text-[#44474D]">
                    <th class="py-3 px-4">Berita</th>
                    <th class="py-3 px-4">Penulis</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4">Tanggal</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#ECEEF0] text-sm">
                @forelse($news as $item)
                    <tr class="hover:bg-[#F8FAFC]">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                @if($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-12 h-12 object-cover rounded-sm border border-[#C5C6CE] shrink-0">
                                @else
                                    <div class="w-12 h-12 bg-[#ECEEF0] rounded-sm flex items-center justify-center text-[10px] font-mono text-[#44474D] shrink-0">N/A</div>
                                @endif
                                <div class="min-w-0">
                                    <p class="font-semibold text-[#142744] truncate max-w-md">{{ $item->title }}</p>
                                    <p class="text-xs font-mono text-[#44474D] truncate max-w-md">/{{ $item->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-[#44474D]">{{ $item->user?->name ?? '-' }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 text-[11px] font-mono uppercase rounded-sm font-medium {{ $item->status === 'published' ? 'bg-[#DCEEFF] text-[#142744]' : 'bg-[#ECEEF0] text-[#44474D]' }}">
                                {{ $item->status === 'published' ? 'Terbit' : 'Draf' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-xs font-mono text-[#44474D]">
                            {{ ($item->published_at ?? $item->created_at)->format('d M Y') }}
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-3">
                                <a href="{{ route('admin.news.edit', $item) }}" class="text-xs font-semibold text-[#142744] hover:text-[#30628C]">Edit</a>
                                <form method="POST" action="{{ route('admin.news.destroy', $item) }}" onsubmit="return confirm('Hapus berita ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-[#BA1A1A] hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 px-4 text-center text-sm text-[#44474D]">Belum ada berita yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($news->hasPages())
        <div class="p-4 border-t border-[#C5C6CE]">
            {{ $news->links() }}
        </div>
    @endif
</div>
@endsection
