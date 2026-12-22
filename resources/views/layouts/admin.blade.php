<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - CalisthenicsApp</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f0efe9;
            font-family: system-ui, -apple-system, sans-serif;
        }
    </style>
</head>

<body class="workspace-shell text-gray-800 min-h-screen p-4 md:p-6 flex gap-6">
    @php
        $navItems = [
            ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'fa-tachograph-digital', 'label' => 'Tổng quan'],
            ['route' => 'admin.exercises.index', 'pattern' => 'admin.exercises.*', 'icon' => 'fa-dumbbell', 'label' => 'Bài tập'],
            ['route' => 'admin.workout-templates.index', 'pattern' => 'admin.workout-templates.*', 'icon' => 'fa-clipboard-list', 'label' => 'Giáo án mẫu'],
            ['route' => 'admin.categories.index', 'pattern' => 'admin.categories.*', 'icon' => 'fa-layer-group', 'label' => 'Danh mục'],
            ['route' => 'admin.feedbacks.index', 'pattern' => 'admin.feedbacks.*', 'icon' => 'fa-comments', 'label' => 'Phản hồi & Yêu cầu'],
            ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'fa-users', 'label' => 'Tài khoản'],
            ['route' => 'admin.pt-applications.index', 'pattern' => 'admin.pt-applications.*', 'icon' => 'fa-user-tie', 'label' => 'Đơn đăng ký PT'],
        ];
    @endphp
    <x-workspace-sidebar
        :home-route="route('admin.dashboard')"
        :nav-items="$navItems"
        storage-key="calisthenics_admin_sidebar_expanded"
    />

    <!-- Content Wrapper -->
    <div class="flex-1 flex flex-col gap-6 min-w-0">
        <!-- Top Search & Profile Bar -->
        <header class="flex flex-wrap justify-between items-center gap-4">
            <div class="rounded-3xl bg-white px-6 py-3 shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Hello, {{ auth()->user()->name }}!</h1>
                <p class="text-xs text-gray-500 font-medium mt-0.5">Explore information and activity about
                    CalisthenicsApp</p>
            </div>

            <div class="flex items-center gap-4">
                <div class="relative">
                    <input type="text" placeholder="Search..."
                        class="bg-white rounded-full px-5 py-2.5 text-sm w-64 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 pr-10">
                    <button
                        class="absolute right-2 top-1.5 w-7 h-7 bg-[#2d4a3e] text-white rounded-full flex items-center justify-center text-xs">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>

                <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center text-gray-600 shadow-sm">
                    <i class="fa-regular fa-bell"></i>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-1 min-w-0">
            @if (session('success'))
                <div
                    class="bg-[#2d4a3e] text-white px-5 py-3 rounded-2xl mb-6 shadow-sm text-sm font-medium flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="opacity-70 hover:opacity-100">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-500 text-white px-5 py-3 rounded-2xl mb-6 shadow-sm text-sm font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>

</html>