<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - CalisthenicsApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f0efe9;
            font-family: system-ui, -apple-system, sans-serif;
        }
    </style>
</head>

<body class="text-gray-800 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl p-8 md:p-10 shadow-sm w-full max-w-md space-y-6">
        <div class="flex flex-col items-center text-center">
            <div
                class="w-14 h-14 rounded-2xl bg-[#2d4a3e] text-white flex items-center justify-center text-2xl font-bold shadow-md mb-4">
                C
            </div>
            <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Calisthenics Backend</h2>
            <p class="text-xs text-gray-500 mt-1">Đăng nhập để quản lý hệ thống CalisthenicsApp</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-500 text-white px-4 py-3 rounded-2xl text-xs font-medium shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="admin@example.com"
                    class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Mật khẩu</label>
                <input type="password" name="password" required placeholder="••••••••"
                    class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-[#2d4a3e] text-white py-3.5 rounded-2xl font-semibold text-sm hover:bg-[#233b31] transition shadow-md">
                    Đăng nhập
                </button>
            </div>
        </form>
    </div>
</body>

</html>