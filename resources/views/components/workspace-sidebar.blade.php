@props(['homeRoute', 'navItems', 'storageKey'])

<aside id="geminiSidebar" data-storage-key="{{ $storageKey }}"
    class="gemini-sidebar bg-white rounded-3xl p-3.5 flex flex-col justify-between shadow-sm shrink-0 min-h-[92vh] sticky top-4 md:top-6 self-start">
    <div class="sidebar-main flex flex-col gap-6 w-full">
        <div class="sidebar-header flex items-center w-full px-0.5">
            <a href="{{ $homeRoute }}" class="flex items-center min-w-0 group">
                <span
                    class="w-11 h-11 rounded-2xl bg-[#2d4a3e] text-white flex items-center justify-center text-lg font-bold shadow-md shrink-0">
                    C
                </span>
                <span class="brand-text text-sm font-bold text-gray-900 tracking-tight">
                    Calisthenics
                </span>
            </a>

            <button type="button" id="sidebarToggle" title="Thu gọn / Mở rộng menu"
                aria-label="Thu gọn hoặc mở rộng menu"
                class="w-9 h-9 rounded-xl text-gray-500 hover:bg-[#f0efe9] hover:text-[#2d4a3e] flex items-center justify-center transition shrink-0">
                <i id="sidebarToggleIcon" class="fa-solid fa-table-columns text-sm"></i>
            </button>
        </div>

        <nav class="sidebar-navigation flex flex-col gap-2 w-full">
            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['pattern']); @endphp
                <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                    aria-current="{{ $active ? 'page' : 'false' }}"
                    class="nav-item h-12 rounded-2xl flex items-center transition {{ $active ? 'bg-[#2d4a3e] text-white shadow-sm' : 'text-gray-500 hover:bg-[#f0efe9] hover:text-gray-900' }}">
                    <i class="fa-solid {{ $item['icon'] }} text-base w-5 text-center shrink-0"></i>
                    <span class="nav-label text-sm font-medium">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="sidebar-footer flex flex-col gap-2 w-full pt-3 border-t border-gray-100">
        <div class="sidebar-user nav-item h-11 rounded-2xl flex items-center text-gray-700 bg-[#f0efe9]/70"
            title="{{ auth()->user()->name }}">
            <span
                class="w-7 h-7 rounded-full bg-[#2d4a3e]/15 text-[#2d4a3e] flex items-center justify-center text-xs font-bold shrink-0">
                {{ strtoupper(mb_substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </span>
            <div class="user-meta flex flex-col leading-tight min-w-0">
                <span class="text-xs font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</span>
                <span class="text-[11px] text-gray-500 truncate">{{ strtoupper(auth()->user()->role ?? 'USER') }}</span>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit" title="Đăng xuất"
                class="nav-item w-full h-11 rounded-2xl text-gray-500 hover:bg-red-50 hover:text-red-600 flex items-center transition">
                <i class="fa-solid fa-right-from-bracket text-base w-5 text-center shrink-0"></i>
                <span class="nav-label text-sm font-medium">Đăng xuất</span>
            </button>
        </form>
    </div>
</aside>

<style>
    .gemini-sidebar {
        width: 5.5rem;
        transition: width 220ms cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    .gemini-sidebar.is-expanded {
        width: 16.5rem;
    }

    .gemini-sidebar .nav-label,
    .gemini-sidebar .brand-text,
    .gemini-sidebar .user-meta {
        opacity: 0;
        max-width: 0;
        overflow: hidden;
        white-space: nowrap;
        transition: opacity 160ms ease, max-width 220ms ease;
    }

    .gemini-sidebar.is-expanded .nav-label,
    .gemini-sidebar.is-expanded .brand-text,
    .gemini-sidebar.is-expanded .user-meta {
        opacity: 1;
        max-width: 12rem;
        margin-left: 0.75rem;
    }

    .gemini-sidebar:not(.is-expanded) .nav-item {
        justify-content: center;
        padding-inline: 0;
    }

    .gemini-sidebar.is-expanded .nav-item {
        justify-content: flex-start;
        padding-inline: 0.875rem;
    }

    .gemini-sidebar:not(.is-expanded) .sidebar-header {
        flex-direction: column;
        gap: 0.625rem;
    }

    .gemini-sidebar.is-expanded .sidebar-header {
        flex-direction: row;
        justify-content: space-between;
    }

    @media (max-width: 767px) {
        .workspace-shell {
            flex-direction: column;
            gap: 1rem;
            padding: 1rem;
        }

        .gemini-sidebar,
        .gemini-sidebar.is-expanded {
            width: 100%;
            min-height: 0;
            position: static;
        }

        .gemini-sidebar .sidebar-main,
        .gemini-sidebar:not(.is-expanded) .sidebar-header {
            flex-direction: column;
        }

        .gemini-sidebar .sidebar-header,
        .gemini-sidebar.is-expanded .sidebar-header {
            flex-direction: row;
            justify-content: space-between;
        }

        .gemini-sidebar .nav-label,
        .gemini-sidebar .brand-text,
        .gemini-sidebar .user-meta {
            opacity: 1;
            max-width: 12rem;
            margin-left: 0.625rem;
        }

        .gemini-sidebar .sidebar-navigation {
            flex-direction: row;
            overflow-x: auto;
            padding-bottom: 0.25rem;
        }

        .gemini-sidebar .nav-item,
        .gemini-sidebar:not(.is-expanded) .nav-item {
            width: auto;
            justify-content: flex-start;
            padding-inline: 0.875rem;
            white-space: nowrap;
        }

        .gemini-sidebar .sidebar-footer {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }

        .gemini-sidebar .sidebar-user {
            max-width: 70%;
        }

        .gemini-sidebar .sidebar-footer form {
            width: auto;
        }
    }
</style>

<script>
    (function () {
        const sidebar = document.getElementById('geminiSidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        const storageKey = sidebar.dataset.storageKey;

        const applyState = (expanded) => {
            sidebar.classList.toggle('is-expanded', expanded);
        };

        applyState(localStorage.getItem(storageKey) === 'true');

        toggleBtn.addEventListener('click', () => {
            const next = !sidebar.classList.contains('is-expanded');
            applyState(next);
            localStorage.setItem(storageKey, String(next));
        });
    })();
</script>
