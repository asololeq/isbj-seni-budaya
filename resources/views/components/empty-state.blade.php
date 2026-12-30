@props(['title' => 'Data Belum Tersedia', 'message' => 'Saat ini belum ada konten yang dipublikasikan untuk kategori ini. Silakan periksa kembali nanti.'])
<div class="py-16 px-4 text-center border border-dashed border-slate-300 rounded-lg bg-slate-50">
    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-[#142744]/5 text-[#142744] mb-4">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
        </svg>
    </div>
    <h3 class="text-lg font-bold text-[#142744] mb-1">{{ $title }}</h3>
    <p class="text-sm text-slate-500 max-w-md mx-auto">{{ $message }}</p>
</div>
