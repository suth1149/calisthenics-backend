<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CalisthenicsApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-900 min-h-screen">
    <nav class="bg-white shadow px-6 py-4 flex justify-between items-center">
        <div class="font-bold text-lg">CalisthenicsApp</div>
        <div class="flex items-center gap-4 text-sm">
            <span>{{ auth()->user()->name ?? 'User' }} ({{ auth()->user()->role ?? '' }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-3 py-1.5 rounded">Đăng xuất</button>
            </form>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto mt-8 px-4">
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded shadow p-6">
            <h1 class="text-xl font-semibold mb-2">Khu vực người dùng</h1>
            <p class="text-gray-600 text-sm">Tài khoản của bạn đang hoạt động trên hệ thống CalisthenicsApp.</p>
        </div>
    </main>
</body>

</html>