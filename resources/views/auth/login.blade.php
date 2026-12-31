<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal ISBJ</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-[#142744] font-sans antialiased flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 bg-white shadow-xl rounded-2xl border border-[#DCEEFF]/60">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold tracking-tight text-[#142744]">JUWUU.</h1>
            <p class="text-sm text-gray-600 mt-1">Institut Seni dan Budaya Juwuu — Admin & Editor Portal</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-4 text-sm text-red-700 bg-red-50 rounded-lg border border-red-200">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#142744] focus:border-transparent text-sm">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-700 mb-2">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#142744] focus:border-transparent text-sm">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#142744] focus:ring-[#142744]">
                    <span class="ml-2 text-gray-600">Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3 px-4 bg-[#142744] hover:bg-[#142744]/90 text-white font-medium rounded-lg transition duration-200 text-sm shadow-md">
                Masuk ke Portal
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-100 text-center space-y-3">
            <a href="{{ route('home') }}" class="inline-block text-xs font-semibold text-[#142744] hover:text-[#30628C] transition-colors">
                &larr; Kembali ke Beranda Publik
            </a>
            <p class="text-xs text-gray-500">
                &copy; {{ date('Y') }} Institut Seni dan Budaya Juwuu. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
