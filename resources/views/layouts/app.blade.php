<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/pmms-logo.png') }}">
    <title>{{ $title ?? 'PMMS' }} · PMMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root { --pmms-blue: #2563eb; --pmms-navy: #10233f; }
        body { font-family: Inter, ui-sans-serif, system-ui; background: #f6f8fb; }
        .sidebar { background: linear-gradient(160deg, #10233f, #173865); }
        .card { box-shadow: 0 10px 30px rgba(16, 35, 63, .06); transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
        .card:hover { transform: translateY(-3px); box-shadow: 0 16px 35px rgba(16, 35, 63, .12); }
        .nav-link { color: #b9c7db; }
        .nav-link { transition: transform .2s ease, background-color .2s ease, color .2s ease; }
        .nav-link.active, .nav-link:hover { background: #1c3c67; color: #fff; transform: translateX(5px); }
        a, button, input, select, textarea { transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease, border-color .2s ease, color .2s ease; }
        button:hover, a:not(.nav-link):hover { transform: translateY(-2px); }
        button:active, a:active { transform: scale(.97); }
        button:focus-visible, a:focus-visible, input:focus, select:focus, textarea:focus { outline: 3px solid rgba(37, 99, 235, .25); outline-offset: 2px; }
        .page-loader { position: fixed; inset: 0; z-index: 9999; display: grid; place-items: center; background: radial-gradient(circle at top, #234b80, #0b172b 70%); color: white; opacity: 0; visibility: hidden; pointer-events: none; transition: opacity .45s ease, visibility .45s ease; }
        .page-loader.is-visible { opacity: 1; visibility: visible; pointer-events: auto; }
        .loader-content { text-align: center; animation: loader-rise .7s ease both; }
        .loader-content img { animation: loader-glow 1.5s ease-in-out infinite alternate; }
        .loader-mark { width: 64px; height: 64px; margin: 0 auto 18px; border: 4px solid rgba(255,255,255,.25); border-top-color: #60a5fa; border-radius: 999px; animation: loader-spin 1s linear infinite; }
        .loader-bar { width: 220px; height: 4px; margin: 18px auto 0; overflow: hidden; border-radius: 999px; background: rgba(255,255,255,.2); }
        .loader-bar::after { content: ''; display: block; width: 45%; height: 100%; border-radius: inherit; background: #60a5fa; animation: loader-progress 1.2s ease-in-out infinite; }
        @keyframes loader-spin { to { transform: rotate(360deg); } }
        @keyframes loader-progress { 0% { transform: translateX(-120%); } 100% { transform: translateX(340%); } }
        @keyframes loader-rise { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes loader-glow { from { filter: drop-shadow(0 0 0 rgba(96,165,250,0)); } to { filter: drop-shadow(0 0 16px rgba(96,165,250,.45)); } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; scroll-behavior: auto !important; transition-duration: .01ms !important; } }
    </style>
</head>
<body class="text-slate-800">
<div id="logout-loader" class="page-loader" aria-live="polite" aria-label="Logging out of PMMS">
    <div class="loader-content"><img src="{{ asset('images/pmms-logo.png') }}" alt="Project Management and Monitoring System" class="mx-auto mb-4 h-28 w-auto object-contain"><div class="loader-mark"></div><p class="text-sm text-blue-100">Project command center</p><div class="loader-bar"></div></div>
</div>
<div class="min-h-screen flex">
    <aside class="sidebar w-64 p-5 hidden md:block">
        <div class="mb-10 rounded-2xl bg-white/95 p-3 shadow-lg"><img src="{{ asset('images/pmms-logo.png') }}" alt="PMMS logo" class="h-24 w-full object-contain"></div>
        <nav class="space-y-2">
            @foreach ([
                ['home', 'Home', '▦'], ['projects', 'Projects', '▤'],
                ['status=completed', 'Completed Projects', '✓'], ['status=active', 'Incomplete Projects', '◷'],
                ['status=pending', 'Pending Projects', '◌'], ['status=upcoming', 'Upcoming Projects', '↗'],
            ] as $item)
                <a href="{{ route('home', str_contains($item[0], '=') ? [explode('=', $item[0])[0] => explode('=', $item[0])[1]] : []) }}" class="nav-link flex gap-3 rounded-xl px-4 py-3 capitalize {{ request('status') === (str_contains($item[0], '=') ? explode('=', $item[0])[1] : null) || ($item[0] === 'home' && !request('status')) ? 'active' : '' }}">
                    <span>{{ $item[2] }}</span>{{ $item[1] }}
                </a>
            @endforeach
        </nav>
        <div class="mt-12 rounded-2xl bg-blue-900/50 p-4 text-sm text-blue-100">
            Keep progress current. The scheduler refreshes expected progress and manual increments each day.
        </div>
    </aside>

    <main class="flex-1 min-w-0">
        <header class="bg-white border-b px-5 md:px-10 py-4 flex items-center justify-between gap-4">
            <form action="{{ route('home') }}" class="flex-1 max-w-xl">
                <input name="search" value="{{ request('search') }}" placeholder="Search projects, locations..." class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-2.5 outline-none focus:ring-2 focus:ring-blue-200">
            </form>
            <div class="flex items-center gap-4">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('users.index') }}" class="text-sm font-semibold text-blue-600">Credentials</a>
                @endif
                <div class="flex items-center gap-2"><img src="{{ asset('images/pmms-logo.png') }}" alt="PMMS logo" class="h-8 w-8 rounded-full object-contain"><span class="text-sm text-slate-500">{{ auth()->user()->name }} · <b class="text-blue-700 uppercase">{{ auth()->user()->role }}</b></span></div>
                <form method="POST" action="{{ route('logout') }}" onsubmit="showLogoutLoader()">
                    @csrf
                    <button class="text-sm text-slate-500 hover:text-red-600">Logout</button>
                </form>
            </div>
        </header>

        <section class="p-5 md:p-10 max-w-[1600px] mx-auto">
            @if (session('success'))
                <div class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-emerald-700">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-red-50 px-4 py-3 text-red-700">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </section>
    </main>
</div>
<script>
    function showLogoutLoader() { document.getElementById('logout-loader')?.classList.add('is-visible'); }
</script>
</body>
</html>
