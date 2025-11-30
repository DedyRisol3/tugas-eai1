<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin • Queue System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-900 to-blue-900 flex items-center justify-center px-4">
    <section class="w-full max-w-md bg-white/90 rounded-3xl shadow-2xl backdrop-blur-lg border border-white/40 p-8 space-y-6">
        <div class="text-center space-y-1">
            <p class="text-sm uppercase tracking-[0.3em] text-slate-500">Queue Service</p>
            <h1 class="text-3xl font-semibold text-slate-900">Admin Login</h1>
            <p class="text-sm text-slate-500">Masuk untuk mengelola antrian dan memanggil pelanggan.</p>
        </div>

        @if ($errors->any())
            <div class="p-3 text-sm text-red-700 bg-red-100 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.perform') }}" method="POST" class="space-y-4">
            @csrf

            <label class="block space-y-1 text-sm font-medium text-slate-600">
                Email
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring focus:ring-blue-200">
            </label>

            <label class="block space-y-1 text-sm font-medium text-slate-600">
                Password
                <input type="password" name="password" required
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring focus:ring-blue-200">
            </label>

            <button type="submit"
                class="w-full rounded-2xl bg-gradient-to-r from-blue-600 to-cyan-500 text-white py-3 text-lg font-semibold shadow-lg shadow-blue-500/30 hover:opacity-95 transition">
                Masuk
            </button>
        </form>
    </section>
</body>

</html>
