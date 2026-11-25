
<!DOCTYPE html>
<html lang="en" id="admin-html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | Branding</title>

    <script>
        const savedTheme = localStorage.getItem('admin-theme') || 'dark';
        document.documentElement.classList.toggle('theme-light', savedTheme === 'light');
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Light Theme */
        .theme-light body {
            background-color: #f8fafc !important;
            color: #1e293b !important;
        }

        .theme-light .bg-slate-950 {
            background-color: #f8fafc !important;
        }

        .theme-light .bg-slate-900 {
            background-color: #ffffff !important;
        }

        .theme-light .bg-slate-800 {
            background-color: #f1f5f9 !important;
        }

        .theme-light .text-white {
            color: #0f172a !important;
        }

        .theme-light .text-slate-200,
        .theme-light .text-slate-300 {
            color: #334155 !important;
        }

        .theme-light .text-slate-400 {
            color: #475569 !important;
        }

        .theme-light .text-slate-500 {
            color: #64748b !important;
        }

        .theme-light .border-slate-700,
        .theme-light .border-slate-800 {
            border-color: #e2e8f0 !important;
        }

        .theme-light .hover\:bg-slate-800:hover,
        .theme-light .hover\:bg-slate-600:hover {
            background-color: #e2e8f0 !important;
        }

        .theme-light .hover\:text-white:hover {
            color: #0f172a !important;
        }
    </style>
</head>

<body class="bg-slate-950 text-slate-200">

    <div class="min-h-screen">

        {{-- Fixed Sidebar --}}
        <aside class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 border-r border-slate-700 flex flex-col">

            <div class="h-20 flex items-center px-6 border-b border-slate-700">
                <h1 class="text-2xl font-bold text-white">
                    Branding
                </h1>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">

                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Main Menu
                </p>

                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"
                >
                    <span>▦</span>
                    <span class="font-medium">Dashboard</span>
                </a>

                <p class="px-3 pt-6 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Management
                </p>

                @if(Route::has('admin.customers.index'))
                    <a
                        href="{{ route('admin.customers.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('admin.customers.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"
                    >
                        <span>♙</span>
                        <span class="font-medium">Customers</span>
                    </a>
                @endif

                @if(Route::has('admin.plans.index'))
                    <a
                        href="{{ route('admin.plans.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('admin.plans.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"
                    >
                        <span>▤</span>
                        <span class="font-medium">Plans</span>
                    </a>
                @endif


                @if(Route::has('admin.plan-requests.index'))
                    <a
                        href="{{ route('admin.plan-requests.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('admin.plan-requests.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"
                    >
                        <span>▣</span>
                        <span class="font-medium">Plan Requests</span>
                    </a>
                @endif


                @if(Route::has('admin.subscriptions.index'))
                    <a
                        href="{{ route('admin.subscriptions.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('admin.subscriptions.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"
                    >
                        <span>◷</span>
                        <span class="font-medium">Subscriptions</span>
                    </a>
                @endif

            
                {{-- Finance Management --}}
                <p class="px-3 pt-6 mb-3 text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Finance
                </p>

                {{-- Finance Overview --}}
                @if(Route::has('admin.finance.index'))
                    <a
                        href="{{ route('admin.finance.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('admin.finance.index') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"
                    >
                        <span>₹</span>
                        <span class="font-medium">Overview</span>
                    </a>
                @endif

                {{-- Payments Collected --}}
                @if(Route::has('admin.finance.payments'))
                    <a
                        href="{{ route('admin.finance.payments') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('admin.finance.payments') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"
                    >
                        <span>↗</span>
                        <span class="font-medium">Payments Collected</span>
                    </a>
                @endif

                {{-- Refunds --}}
                @if(Route::has('admin.finance.refunds'))
                    <a
                        href="{{ route('admin.finance.refunds') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('admin.finance.refunds') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"
                    >
                        <span>↩</span>
                        <span class="font-medium">Refunds</span>
                    </a>
                @endif

                @if(Route::has('admin.payments.index'))
                    <a
                        href="{{ route('admin.payments.index') }}"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition
                        {{ request()->routeIs('admin.payments.*') ? 'bg-indigo-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}"
                    >
                        <span>₹</span>
                        <span class="font-medium">Payments</span>
                    </a>
                @endif

            </nav>

            <div class="p-4 border-t border-slate-700">
                <p class="text-xs text-slate-500 text-center">
                    Branding Admin Panel
                </p>
            </div>

        </aside>

        {{-- Main Content --}}
        <div class="ml-64 min-h-screen flex flex-col">

            {{-- Header --}}
            <header class="h-20 bg-slate-900 border-b border-slate-700 flex items-center justify-between px-8">

                <div>
                    <p class="text-sm text-slate-400">
                        Welcome back,
                    </p>

                    <p class="font-semibold text-white">
                        {{ auth()->user()->name }}
                    </p>
                </div>

                {{-- Theme Toggle + Logout --}}
                <div class="flex items-center gap-3">

                    <button
                        type="button"
                        id="theme-toggle"
                        onclick="toggleAdminTheme()"
                        class="px-4 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-xl transition font-medium"
                    >
                        <span id="theme-icon">☀️</span>
                        <span id="theme-label">Light Mode</span>
                    </button>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="px-4 py-2.5 bg-slate-800 hover:bg-red-600 text-slate-300 hover:text-white rounded-xl transition font-medium"
                        >
                            Logout
                        </button>
                    </form>

                </div>

            </header>

            {{-- Page Content --}}
            <main class="flex-1 p-8">

                @if(session('success'))
                    <div class="mb-6 rounded-xl border border-green-500/30 bg-green-500/10 px-5 py-3 text-green-400">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-5 py-3 text-red-400">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')

            </main>

            <footer class="px-8 py-4 border-t border-slate-800 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} Branding. All rights reserved.
            </footer>

        </div>

    </div>

    <script>
        function applyAdminTheme(theme) {
            const isLight = theme === 'light';

            document.documentElement.classList.toggle('theme-light', isLight);

            document.getElementById('theme-icon').textContent =
                isLight ? '🌙' : '☀️';

            document.getElementById('theme-label').textContent =
                isLight ? 'Dark Mode' : 'Light Mode';
        }

        function toggleAdminTheme() {
            const currentTheme =
                localStorage.getItem('admin-theme') || 'dark';

            const newTheme =
                currentTheme === 'dark' ? 'light' : 'dark';

            localStorage.setItem('admin-theme', newTheme);

            applyAdminTheme(newTheme);
        }

        applyAdminTheme(
            localStorage.getItem('admin-theme') || 'dark'
        );
    </script>

</body>
</html>
