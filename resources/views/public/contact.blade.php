@extends('layouts.app', ['title' => 'Kontak Institusi — Institut Seni dan Budaya Juwuu'])

@section('content')
<section class="py-16 bg-[#142744] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs uppercase tracking-[0.3em] text-[#8AB9E8] font-mono mb-3 block">Hubungi Kami</span>
        <h1 class="text-4xl sm:text-6xl font-black tracking-tight mb-6">Kontak Institusi</h1>
        <p class="text-slate-300 max-w-3xl text-sm sm:text-base leading-relaxed">
            Punya pertanyaan mengenai program akademik, pameran, atau ingin menjalin kerjasama riset dan industri? Silakan hubungi kami melalui saluran berikut.
        </p>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <!-- Informasi -->
            <div class="space-y-12">
                <div class="space-y-4">
                    <h3 class="text-xl font-black text-[#142744]">Kantor Pusat JUWUU.</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Jl. Seniman Raya No. 42, Kompleks Kesenian Kontemporer, Kota Juwuu, Indonesia 55221.
                    </p>
                </div>
                <div class="space-y-4 font-mono text-sm">
                    <p class="text-[#142744]">Email: <span class="font-bold text-[#8AB9E8]">info@juwuu.ac.id</span></p>
                    <p class="text-[#142744]">Telp: <span class="font-bold text-[#8AB9E8]">(021) 555-JUWUU</span></p>
                    <p class="text-[#142744]">Jam Kerja: <span class="font-bold text-[#8AB9E8]">Senin - Jumat, 08.00 - 16.00</span></p>
                </div>
            </div>

            <!-- Form Kontak -->
            <div class="bg-[#F8FAFC] border border-slate-200 p-8 sm:p-12">
                <form action="#" method="POST" class="space-y-6">
                    <div>
                        <label class="block text-xs font-bold text-[#142744] uppercase tracking-widest mb-2">Nama Lengkap</label>
                        <input type="text" class="w-full bg-white border border-slate-300 p-3 text-sm focus:border-[#142744] outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#142744] uppercase tracking-widest mb-2">Email</label>
                        <input type="email" class="w-full bg-white border border-slate-300 p-3 text-sm focus:border-[#142744] outline-none" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#142744] uppercase tracking-widest mb-2">Pesan</label>
                        <textarea rows="5" class="w-full bg-white border border-slate-300 p-3 text-sm focus:border-[#142744] outline-none" required></textarea>
                    </div>
                    <button type="submit" class="w-full bg-[#142744] text-white py-4 text-xs font-bold uppercase tracking-widest hover:bg-[#8AB9E8] transition-colors">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
