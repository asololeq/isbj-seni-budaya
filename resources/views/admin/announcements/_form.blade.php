@php($isEdit = isset($announcement))
<div class="bg-white border border-[#C5C6CE] rounded-sm p-6 space-y-6">
    <div>
        <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Judul Pengumuman <span class="text-[#BA1A1A]">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $announcement->title ?? '') }}" required
            class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
        @error('title') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="content" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Isi Pengumuman <span class="text-[#BA1A1A]">*</span></label>
        <textarea id="content" name="content" rows="8" required
            class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">{{ old('content', $announcement->content ?? '') }}</textarea>
        @error('content') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="file_attachment" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Lampiran Dokumen / Gambar (Opsional)</label>
            @if($isEdit && $announcement->attachment_url)
                <div class="mb-2 text-xs">
                    <a href="{{ $announcement->attachment_url }}" target="_blank" rel="noopener" class="font-mono text-[#30628C] hover:underline">Lihat lampiran saat ini &nearr;</a>
                    <p class="text-[11px] text-[#44474D] mt-0.5">Biarkan kosong jika tidak ingin mengganti lampiran.</p>
                </div>
            @endif
            <input type="file" id="file_attachment" name="file_attachment" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                class="w-full text-xs text-[#44474D] file:mr-3 file:py-2 file:px-3 file:border-0 file:text-xs file:font-semibold file:bg-[#DCEEFF] file:text-[#142744] hover:file:bg-[#8AB9E8]/40 border border-[#C5C6CE] rounded-sm p-1.5">
            <p class="text-[11px] text-[#44474D] mt-1">Format: PDF, DOC, DOCX, JPG, PNG. Maksimal 5 MB.</p>
            @error('file_attachment') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="space-y-4">
            <div>
                <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Status Publikasi <span class="text-[#BA1A1A]">*</span></label>
                <select id="status" name="status" required
                    class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm bg-white focus:border-[#142744] focus:outline-none">
                    <option value="published" @selected(old('status', $announcement->status ?? 'published') === 'published')>Terbit (Tampil di Publik)</option>
                    <option value="draft" @selected(old('status', $announcement->status ?? '') === 'draft')>Draf (Disembunyikan)</option>
                </select>
                @error('status') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="published_at" class="block text-xs font-semibold uppercase tracking-wider text-[#142744] mb-1.5">Tanggal Publikasi</label>
                <input type="date" id="published_at" name="published_at"
                    value="{{ old('published_at', isset($announcement) && $announcement->published_at ? $announcement->published_at->format('Y-m-d') : '') }}"
                    class="w-full px-3.5 py-2.5 text-sm border border-[#C5C6CE] rounded-sm focus:border-[#142744] focus:outline-none">
                @error('published_at') <p class="text-xs text-[#BA1A1A] mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    <div class="pt-4 border-t border-[#C5C6CE] flex items-center justify-end gap-3">
        <a href="{{ route('admin.announcements.index') }}" class="px-4 py-2.5 border border-[#C5C6CE] text-xs font-semibold uppercase tracking-wider text-[#142744] rounded-sm hover:bg-[#F2F4F6]">Batal</a>
        <button type="submit" class="px-5 py-2.5 bg-[#142744] text-white text-xs font-semibold uppercase tracking-wider rounded-sm hover:bg-[#30628C] transition-colors">
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}
        </button>
    </div>
</div>
