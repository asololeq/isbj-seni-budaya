@php($isEdit = isset($exhibition))
<div class="bg-white border border-[#C5C6CE] rounded-sm p-6 space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Judul Pameran <span class="text-[#BA1A1A]">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $exhibition->title ?? '') }}" required
                class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            @error('title') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="location" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Lokasi / Galeri <span class="text-[#BA1A1A]">*</span></label>
            <input type="text" id="location" name="location" value="{{ old('location', $exhibition->location ?? '') }}" required placeholder="Contoh: Galeri Utama JUWUU."
                class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            @error('location') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="start_date" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Tanggal Mulai <span class="text-[#BA1A1A]">*</span></label>
            <input type="date" id="start_date" name="start_date"
                value="{{ old('start_date', isset($exhibition) && $exhibition->start_date ? $exhibition->start_date->format('Y-m-d') : '') }}" required
                class="w-full px-3.5 py-2.5 text-sm font-mono border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            @error('start_date') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="end_date" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Tanggal Selesai <span class="text-[#BA1A1A]">*</span></label>
            <input type="date" id="end_date" name="end_date"
                value="{{ old('end_date', isset($exhibition) && $exhibition->end_date ? $exhibition->end_date->format('Y-m-d') : '') }}" required
                class="w-full px-3.5 py-2.5 text-sm font-mono border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            <p class="text-[11px] text-[#44474D] mt-1">Status Mendatang / Berlangsung / Selesai ditentukan otomatis dari tanggal.</p>
            @error('end_date') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Deskripsi Kuratorial & Informasi Pameran <span class="text-[#BA1A1A]">*</span></label>
        <textarea id="description" name="description" rows="6" required
            class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">{{ old('description', $exhibition->description ?? '') }}</textarea>
        @error('description') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Poster / Visual Pameran (Opsional)</label>
            @if($isEdit && $exhibition->image_url)
                <div class="mb-3">
                    <img src="{{ $exhibition->image_url }}" alt="{{ $exhibition->title }}" class="h-28 w-auto object-cover rounded-sm border border-[#C5C6CE]">
                    <p class="text-[11px] text-[#44474D] mt-1">Biarkan kosong jika tidak ingin mengganti poster.</p>
                </div>
            @endif
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
                class="w-full text-xs text-[#44474D] file:mr-3 file:py-2 file:px-3 file:border-0 file:text-xs file:font-semibold file:bg-[#DCEEFF] file:text-[#142744] hover:file:bg-[#8AB9E8]/40 border border-[#C5C6CE] rounded-sm p-1.5">
            <p class="text-[11px] text-[#44474D] mt-1">Format: JPG, PNG, WEBP. Maksimal 2 MB.</p>
            @error('image') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Status Publikasi <span class="text-[#BA1A1A]">*</span></label>
            <select id="status" name="status" required
                class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm bg-white focus:border-[#142744] focus:outline-none">
                <option value="published" @selected(old('status', $exhibition->status ?? 'published') === 'published')>Terbit (Tampil di Publik)</option>
                <option value="draft" @selected(old('status', $exhibition->status ?? '') === 'draft')>Draf (Disembunyikan)</option>
            </select>
            @error('status') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="pt-4 border-t border-[#C5C6CE] flex items-center justify-end gap-3">
        <a href="{{ route('admin.exhibitions.index') }}" class="px-4 py-2.5 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider text-[#142744] rounded-sm hover:bg-[#F2F4F6]">Batal</a>
        <button type="submit" class="px-5 py-2.5 bg-[#142744] text-white text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Agenda Pameran' }}
        </button>
    </div>
</div>
