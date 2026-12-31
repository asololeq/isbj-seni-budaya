@extends('layouts.admin', [
    'title' => 'Kelola Agenda Pameran',
    'eyebrow' => 'Agenda & Pergelaran',
    'heading' => 'Agenda Pameran',
    'subheading' => 'Kelola jadwal pameran mendatang, berlangsung, dan arsip pameran selesai.'
])

@section('actions')
    <a href="{{ route('admin.exhibitions.create') }}" class="px-4 py-2.5 bg-[#142744] text-white text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">
        + Tambah Pameran
    </a>
@endsection

@section('content')
<div class="bg-white border border-[#C5C6CE] rounded-sm">
    <form method="GET" action="{{ route('admin.exhibitions.index') }}" class="p-4 border-b border-[#C5C6CE] flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau lokasi pameran..."
            class="flex-1 px-3 py-2 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
        <select name="status" class="px-3 py-2 text-sm border border-[#C5C6CE] rounded-sm bg-white focus:border-[#142744] focus:outline-none">
            <option value="">Semua Status Publikasi</option>
            <option value="published" @selected(request('status') === 'published')>Terbit</option>
            <option value="draft" @selected(request('status') === 'draft')>Draf</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-[#142744] text-white text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.exhibitions.index') }}" class="px-3 py-2 border border-[#C5C6CE] text-xs font-medium rounded-sm hover:bg-[#F2F4F6]">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#C5C6CE] bg-[#F8FAFC] text-[11px] font-mono uppercase tracking-wider text-[#44474D]">
                    <th class="py-3 px-4">Pameran</th>
                    <th class="py-3 px-4">Lokasi</th>
                    <th class="py-3 px-4">Rentang Tanggal</th>
                    <th class="py-3 px-4">Waktu</th>
                    <th class="py-3 px-4">Publikasi</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#ECEEF0] text-sm">
                @forelse($exhibitions as $exh)
                    <tr class="hover:bg-[#F8FAFC]">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                @if($exh->image_url)
                                    <img src="{{ $exh->image_url }}" alt="{{ $exh->title }}" class="w-12 h-12 object-cover rounded-sm border border-[#C5C6CE] shrink-0">
                                @endif
                                <div class="min-w-0">
                                    <p class="font-semibold text-[#142744] truncate max-w-xs">{{ $exh->title }}</p>
                                    <p class="text-xs font-mono text-[#44474D] truncate max-w-xs">/{{ $exh->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-[#44474D]">{{ $exh->location }}</td>
                        <td class="py-3.5 px-4 text-xs font-mono text-[#142744] whitespace-nowrap">
                            {{ $exh->start_date->format('d M Y') }} &ndash; {{ $exh->end_date->format('d M Y') }}
                        </td>
                        <td class="py-3.5 px-4">
                            @php($tStatus = $exh->temporal_status)
                            <span class="px-2 py-1 text-[10px] font-mono uppercase rounded-sm font-semibold
                                {{ $tStatus === 'ongoing' ? 'bg-[#142744] text-white' : ($tStatus === 'upcoming' ? 'bg-[#F5E5D9] text-[#221A13]' : 'bg-[#ECEEF0] text-[#44474D]') }}">
                                {{ $exh->temporal_status_label }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 text-[11px] font-mono uppercase rounded-sm font-medium {{ $exh->status === 'published' ? 'bg-[#DCEEFF] text-[#142744]' : 'bg-[#ECEEF0] text-[#44474D]' }}">
                                {{ $exh->status === 'published' ? 'Terbit' : 'Draf' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-3">
                                <a href="{{ route('admin.exhibitions.edit', $exh) }}" class="text-xs font-semibold text-[#142744] hover:text-[#30628C]">Edit</a>
                                <form method="POST" action="{{ route('admin.exhibitions.destroy', $exh) }}" onsubmit="return confirm('Hapus agenda pameran ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-[#BA1A1A] hover:underline">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 px-4 text-center text-sm text-[#44474D]">Belum ada agenda pameran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($exhibitions->hasPages())
        <div class="p-4 border-t border-[#C5C6CE]">
            {{ $exhibitions->links() }}
        </div>
    @endif
</div>
@endsection
