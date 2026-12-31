@php($isEdit = isset($user))
<div class="bg-white border border-[#C5C6CE] rounded-sm p-6 space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Nama Lengkap <span class="text-[#BA1A1A]">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" required
                class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            @error('name') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Alamat Email <span class="text-[#BA1A1A]">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" required
                class="w-full px-3.5 py-2.5 text-sm font-mono border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            @error('email') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="role" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Role Hak Akses <span class="text-[#BA1A1A]">*</span></label>
        <select id="role" name="role" required
            class="w-full md:w-1/2 px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm bg-white focus:border-[#142744] focus:outline-none">
            <option value="editor" @selected(old('role', $user->role ?? 'editor') === 'editor')>Editor (Berita, Pengumuman, Karya, Pameran)</option>
            <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Admin (Akses Penuh Seluruh Modul & Pengguna)</option>
        </select>
        @error('role') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2 border-t border-[#ECEEF0]">
        <div>
            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">
                Password {{ $isEdit ? 'Baru (Kosongkan jika tidak diubah)' : '' }} @if(!$isEdit)<span class="text-[#BA1A1A]">*</span>@endif
            </label>
            <input type="password" id="password" name="password" @if(!$isEdit) required @endif autocomplete="new-password"
                class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            <p class="text-[11px] text-[#44474D] mt-1">Minimal 8 karakter.</p>
            @error('password') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">
                Konfirmasi Password @if(!$isEdit)<span class="text-[#BA1A1A]">*</span>@endif
            </label>
            <input type="password" id="password_confirmation" name="password_confirmation" @if(!$isEdit) required @endif autocomplete="new-password"
                class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
        </div>
    </div>

    <div class="pt-4 border-t border-[#C5C6CE] flex items-center justify-end gap-3">
        <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider text-[#142744] rounded-sm hover:bg-[#F2F4F6]">Batal</a>
        <button type="submit" class="px-5 py-2.5 bg-[#142744] text-white text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">
            {{ $isEdit ? 'Simpan Perubahan' : 'Buat Akun Pengguna' }}
        </button>
    </div>
</div>
