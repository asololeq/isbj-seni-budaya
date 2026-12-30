<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - Portal ISBJ</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-[#142744] font-sans antialiased min-h-screen">
    <nav class="bg-[#142744] text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <span class="font-bold text-lg tracking-wider">JUWUU. ADMIN</span>
                <a href="{{ route('admin.dashboard') }}" class="text-xs text-[#DCEEFF] hover:underline">&larr; Kembali ke Dashboard</a>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-sm">Admin: {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs bg-red-600/80 hover:bg-red-600 text-white px-3 py-2 rounded transition">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
            <h1 class="text-2xl font-bold mb-4">Manajemen Pengguna</h1>
            <p class="text-gray-600 mb-6">Daftar seluruh pengguna sistem (Hanya dapat diakses oleh Administrator).</p>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase">
                            <th class="py-3 px-4">Nama</th>
                            <th class="py-3 px-4">Email</th>
                            <th class="py-3 px-4">Role</th>
                            <th class="py-3 px-4">Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach(\App\Models\User::all() as $user)
                            <tr>
                                <td class="py-3 px-4 font-medium">{{ $user->name }}</td>
                                <td class="py-3 px-4 text-gray-600">{{ $user->email }}</td>
                                <td class="py-3 px-4">
                                    <span class="px-2.5 py-1 text-xs rounded font-semibold {{ $user->isAdmin() ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
