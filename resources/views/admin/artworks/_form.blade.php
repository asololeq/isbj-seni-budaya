@php($isEdit = isset($artwork))
<div class="bg-white border border-[#C5C6CE] rounded-sm p-6 space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Judul Karya <span class="text-[#BA1A1A]">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $artwork->title ?? '') }}" required
                class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            @error('title') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="artist_name" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Nama Kreator / Perupa <span class="text-[#BA1A1A]">*</span></label>
            <input type="text" id="artist_name" name="artist_name" value="{{ old('artist_name', $artwork->artist_name ?? '') }}" required
                class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            @error('artist_name') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Kategori Karya <span class="text-[#BA1A1A]">*</span></label>
            <input type="text" id="category" name="category" list="artwork-category-list"
                value="{{ old('category', $artwork->category ?? '') }}" required placeholder="Pilih atau ketik kategori..."
                class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            <datalist id="artwork-category-list">
                <option value="Seni Rupa Murni"></option>
                <option value="Instalasi"></option>
                <option value="Seni Media"></option>
                <option value="Tekstil"></option>
                <option value="Keramik"></option>
                <option value="Desain & Kriya"></option>
                <option value="Seni Pertunjukan"></option>
            </datalist>
            @error('category') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="medium" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Media / Material</label>
            <input type="text" id="medium" name="medium" value="{{ old('medium', $artwork->medium ?? '') }}" placeholder="Contoh: Cat minyak di atas kanvas"
                class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            @error('medium') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="year" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Tahun Penciptaan</label>
            <input type="number" id="year" name="year" min="1900" max="2100" value="{{ old('year', $artwork->year ?? date('Y')) }}"
                class="w-full px-3.5 py-2.5 text-sm font-mono border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
            @error('year') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Catatan Kuratorial & Deskripsi Karya</label>
        <textarea id="description" name="description" rows="5"
            class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">{{ old('description', $artwork->description ?? '') }}</textarea>
        @error('description') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="image" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">
                Foto Visual Karya @if(!$isEdit)<span class="text-[#BA1A1A]">*</span>@endif
            </label>
            @if($isEdit && $artwork->image_url)
                <div class="mb-3">
                    <img src="{{ $artwork->image_url }}" alt="{{ $artwork->title }}" class="h-32 w-auto object-cover rounded-sm border border-[#C5C6CE]">
                    <p class="text-[11px] text-[#44474D] mt-1">Biarkan kosong jika tidak ingin mengganti foto karya.</p>
                </div>
            @endif
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" @if(!$isEdit) required @endif
                class="w-full text-xs text-[#44474D] file:mr-3 file:py-2 file:px-3 file:border-0 file:text-xs file:font-semibold file:bg-[#DCEEFF] file:text-[#142744] hover:file:bg-[#8AB9E8]/40 border border-[#C5C6CE] rounded-sm p-1.5">
            <p class="text-[11px] text-[#44474D] mt-1">Format: JPG, PNG, WEBP. Maksimal 2 MB.</p>
            @error('image') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-4">
            <div>
                <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Status Publikasi <span class="text-[#BA1A1A]">*</span></label>
                <select id="status" name="status" required
                    class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm bg-white focus:border-[#142744] focus:outline-none">
                    <option value="published" @selected(old('status', $artwork->status ?? 'published') === 'published')>Terbit (Tampil di Galeri)</option>
                    <option value="draft" @selected(old('status', $artwork->status ?? '') === 'draft')>Draf (Disembunyikan)</option>
                </select>
                @error('status') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-2">
                <input type="hidden" name="is_featured" value="0">
                <label class="inline-flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1"
                        @checked((bool) old('is_featured', $artwork->is_featured ?? false))
                        class="rounded-sm border-[#C5C6CE] text-[#142744] focus:ring-[#142744]">
                    <span class="text-sm font-medium text-[#142744]">Tandai sebagai Karya Unggulan di Beranda</span>
                </label>
                @error('is_featured') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="pt-4 border-t border-[#C5C6CE] flex items-center justify-end gap-3">
        <a href="{{ route('admin.artworks.index') }}" class="px-4 py-2.5 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider text-[#142744] rounded-sm hover:bg-[#F2F4F6]">Batal</a>
        <button type="submit" class="px-5 py-2.5 bg-[#142744] text-white text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">
            {{ $isEdit ? 'Simpan Perubahan' : 'Unggah & Simpan Karya' }}
        </button>
    </div>
</div>
