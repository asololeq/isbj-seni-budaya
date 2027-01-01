@extends('layouts.admin', [
    'title' => 'Kelola Pengumuman',
    'heading' => 'Pengumuman Akademik',
    'subheading' => 'Kelola pengumuman resmi kampus dan dokumen lampiran.'
])

@section('actions')
    <a href="{{ route('admin.announcements.create') }}" class="px-4 py-2.5 bg-[#142744] text-white text-sm font-semibold rounded-sm hover:bg-[#30628C] transition-colors">
        + Tambah Pengumuman
    </a>
@endsection

@section('content')
<div class="bg-white border border-[#C5C6CE] rounded-sm">
    <form method="GET" action="{{ route('admin.announcements.index') }}" class="p-4 border-b border-[#C5C6CE] flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul pengumuman..."
            class="flex-1 px-3.5 py-2 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
        <select name="status" class="px-3.5 py-2 text-sm border border-[#C5C6CE] rounded-sm bg-white focus:border-[#142744] focus:outline-none">
            <option value="">Semua Status</option>
            <option value="published" @selected(request('status') === 'published')>Terbit</option>
            <option value="draft" @selected(request('status') === 'draft')>Draf</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-[#142744] text-white text-sm font-semibold rounded-sm hover:bg-[#30628C] transition-colors">Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.announcements.index') }}" class="px-3.5 py-2 border border-[#C5C6CE] text-sm font-medium rounded-sm hover:bg-[#F2F4F6]">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#C5C6CE] bg-[#F8FAFC] text-xs font-semibold text-[#44474D]">
                    <th class="py-3.5 px-4">Judul Pengumuman</th>
                    <th class="py-3.5 px-4">Lampiran</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4">Tanggal</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#ECEEF0] text-sm">
                @forelse($announcements as $item)
                    <tr class="hover:bg-[#F8FAFC]">
                        <td class="py-3.5 px-4">
                            <p class="font-semibold text-[#142744] max-w-md truncate">{{ $item->title }}</p>
                        </td>
                        <td class="py-3.5 px-4 text-sm">
                            @if($item->attachment_url)
                                <a href="{{ $item->attachment_url }}" target="_blank" rel="noopener" class="font-medium text-[#30628C] hover:underline">Lihat File &nearr;</a>
                            @else
                                <span class="text-[#44474D]">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 text-xs rounded-sm font-semibold {{ $item->status === 'published' ? 'bg-[#DCEEFF] text-[#142744]' : 'bg-[#ECEEF0] text-[#44474D]' }}">
                                {{ $item->status === 'published' ? 'Terbit' : 'Draf' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-sm text-[#44474D] tabular-nums">
                            {{ ($item->published_at ?? $item->created_at)->format('d M Y') }}
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-3">
                                <a href="{{ route('admin.announcements.edit', $item) }}" class="text-sm font-semibold text-[#142744] hover:text-[#30628C]">Edit</a>
                                <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" onsubmit="return confirm('Hapus pengumuman ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-semibold text-[#BA1A1A] hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 px-4 text-center text-sm text-[#44474D]">Belum ada pengumuman yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($announcements->hasPages())
        <div class="p-4 border-t border-[#C5C6CE]">
            {{ $announcements->links() }}
        </div>
    @endif
</div>
@endsection
