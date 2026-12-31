<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Portal ISBJ</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-[#142744] font-sans antialiased min-h-screen">
    <nav class="bg-[#142744] text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <span class="font-bold text-lg tracking-wider">JUWUU. ADMIN</span>
                <span class="text-xs bg-[#8AB9E8]/20 px-2.5 py-1 rounded text-[#DCEEFF] uppercase font-semibold">{{ auth()->user()->role }}</span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('home') }}" class="text-xs border border-[#DCEEFF]/40 hover:bg-white/10 text-[#DCEEFF] px-3 py-2 rounded transition">
                    Lihat Portal Publik
                </a>
                <span class="text-sm">Halo, {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs bg-red-600/80 hover:bg-red-600 text-white px-3 py-2 rounded transition">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
            <h1 class="text-2xl font-bold mb-4">Dashboard Utama</h1>
            <p class="text-gray-600 mb-6">Selamat datang di panel pengelolaan konten resmi Institut Seni dan Budaya Juwuu.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 bg-[#DCEEFF]/30 rounded-lg border border-[#DCEEFF]">
                    <h3 class="font-semibold text-[#142744] mb-2">Berita & Pengumuman</h3>
                    <p class="text-sm text-gray-600 mb-4">Kelola publikasi berita dan pengumuman kampus.</p>
                </div>
                <div class="p-6 bg-[#DCEEFF]/30 rounded-lg border border-[#DCEEFF]">
                    <h3 class="font-semibold text-[#142744] mb-2">Galeri Karya & Pameran</h3>
                    <p class="text-sm text-gray-600 mb-4">Kelola pameran seni dan galeri karya mahasiswa.</p>
                </div>
                @if(auth()->user()->isAdmin())
                    <div class="p-6 bg-[#142744]/5 rounded-lg border border-[#142744]/20">
                        <h3 class="font-semibold text-[#142744] mb-2">Manajemen Pengguna</h3>
                        <p class="text-sm text-gray-600 mb-4">Kelola akun admin dan editor sistem.</p>
                        <a href="{{ route('admin.users.index') }}" class="text-xs bg-[#142744] text-white px-3 py-2 rounded inline-block">Buka Pengguna</a>
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
