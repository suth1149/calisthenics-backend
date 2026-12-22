<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PT') - CalisthenicsApp</title>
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
            ['route' => 'pt.dashboard', 'pattern' => 'pt.dashboard', 'icon' => 'fa-gauge-high', 'label' => 'Tổng quan'],
            ['route' => 'pt.students.index', 'pattern' => 'pt.students.*', 'icon' => 'fa-users', 'label' => 'Học viên'],
            ['route' => 'pt.exercises.index', 'pattern' => 'pt.exercises.*', 'icon' => 'fa-dumbbell', 'label' => 'Bài tập đã gửi'],
            ['route' => 'pt.workout-templates.index', 'pattern' => 'pt.workout-templates.*', 'icon' => 'fa-clipboard-list', 'label' => 'Giáo án của tôi'],
            ['route' => 'pt.statistics', 'pattern' => 'pt.statistics', 'icon' => 'fa-chart-column', 'label' => 'Thống kê'],
        ];
    @endphp
    <x-workspace-sidebar
        :home-route="route('pt.dashboard')"
        :nav-items="$navItems"
        storage-key="calisthenics_pt_sidebar_expanded"
    />

    <div class="flex-1 flex flex-col gap-6 min-w-0">
        <header class="flex flex-wrap justify-between items-center gap-4">
            <div class="rounded-3xl bg-white px-6 py-3 shadow-sm">
                <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Hello, {{ auth()->user()->name }}!</h1>
                <p class="text-xs text-gray-500 font-medium mt-0.5">Personal Trainer Workspace - CalisthenicsApp</p>
            </div>
        </header>

        <main class="flex-1">
            @if (session('success'))
                <div class="bg-[#2d4a3e] text-white px-5 py-3 rounded-2xl mb-6 shadow-sm text-sm font-medium flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="opacity-70 hover:opacity-100">&times;</button>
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
