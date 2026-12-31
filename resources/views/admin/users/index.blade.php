@extends('layouts.admin', [
    'title' => 'Manajemen Pengguna',
    'eyebrow' => 'Administrasi Sistem',
    'heading' => 'Manajemen Pengguna & Role',
    'subheading' => 'Kelola akun Administrator dan Editor portal JUWUU. (Khusus Admin).'
])

@section('actions')
    <a href="{{ route('admin.users.create') }}" class="px-4 py-2.5 bg-[#142744] text-white text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">
        + Tambah Pengguna
    </a>
@endsection

@section('content')
<div class="bg-white border border-[#C5C6CE] rounded-sm">
    <form method="GET" action="{{ route('admin.users.index') }}" class="p-4 border-b border-[#C5C6CE] flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email pengguna..."
            class="flex-1 px-3 py-2 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
        <select name="role" class="px-3 py-2 text-sm border border-[#C5C6CE] rounded-sm bg-white focus:border-[#142744] focus:outline-none">
            <option value="">Semua Role</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            <option value="editor" @selected(request('role') === 'editor')>Editor</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 bg-[#142744] text-white text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">Filter</button>
            @if(request()->hasAny(['search', 'role']))
                <a href="{{ route('admin.users.index') }}" class="px-3 py-2 border border-[#C5C6CE] text-xs font-medium rounded-sm hover:bg-[#F2F4F6]">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-[#C5C6CE] bg-[#F8FAFC] text-[11px] font-mono uppercase tracking-wider text-[#44474D]">
                    <th class="py-3 px-4">Nama</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Role</th>
                    <th class="py-3 px-4">Terdaftar</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#ECEEF0] text-sm">
                @forelse($users as $user)
                    <tr class="hover:bg-[#F8FAFC]">
                        <td class="py-3.5 px-4 font-semibold text-[#142744]">
                            {{ $user->name }}
                            @if($user->id === auth()->id())
                                <span class="ml-1.5 text-[10px] font-mono uppercase px-1.5 py-0.5 bg-[#F5E5D9] text-[#221A13] rounded-sm">Anda</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-xs font-mono text-[#44474D]">{{ $user->email }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 text-[11px] font-mono uppercase rounded-sm font-semibold {{ $user->isAdmin() ? 'bg-[#142744] text-white' : 'bg-[#DCEEFF] text-[#142744]' }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-xs font-mono text-[#44474D]">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-3">
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-xs font-semibold text-[#142744] hover:text-[#30628C]">Edit</a>
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun pengguna ini secara permanen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-[#BA1A1A] hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 px-4 text-center text-sm text-[#44474D]">Belum ada pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="p-4 border-t border-[#C5C6CE]">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
