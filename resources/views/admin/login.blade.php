<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Panel Admin - Pesantren Al-Hulaemiyah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans flex items-center justify-center min-h-screen">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-sm border p-8">
        <div class="text-center mb-6">
            <div class="bg-emerald-700 text-white font-bold w-12 h-12 mx-auto flex items-center justify-center rounded-xl mb-3 text-lg">PA</div>
            <h1 class="text-xl font-bold text-gray-800">Login Panel Admin</h1>
            <p class="text-gray-500 text-xs mt-1">Pesantren Al-Hulaemiyah</p>
        </div>

        @if(session('success'))
            <div class="mb-4 bg-emerald-50 text-emerald-800 p-3 rounded-xl text-xs font-medium">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-red-50 text-red-700 p-3 rounded-xl text-xs">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.process') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Username Admin</label>
                <input type="text" name="username" value="{{ old('username') }}" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-emerald-600">
            </div>
            <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-2.5 px-4 rounded-xl transition text-sm">
                Masuk ke Panel Admin
            </button>
        </form>
    </div>
</body>
</html>