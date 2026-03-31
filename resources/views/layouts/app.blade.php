<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Expense Tracker')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[radial-gradient(circle_at_top,#f8fafc_0%,#eef2ff_42%,#e2e8f0_100%)] text-slate-900 antialiased">
    <div class="fixed inset-x-0 top-0 -z-10 h-72 bg-[radial-gradient(circle_at_top_left,rgba(15,23,42,.16),transparent_40%),radial-gradient(circle_at_top_right,rgba(14,116,144,.18),transparent_35%)]"></div>

    <nav class="mx-auto max-w-7xl px-3 pt-3 sm:px-4 sm:pt-5 lg:px-6">
        <div class="rounded-2xl border border-white/60 bg-white/80 px-3 py-2.5 shadow-[0_30px_80px_-40px_rgba(15,23,42,0.45)] backdrop-blur sm:rounded-[28px] sm:px-5 sm:py-3">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                {{-- Brand --}}
                <div class="flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="text-sm font-extrabold tracking-tight text-slate-950 sm:text-base"><i class="bi bi-wallet2 mr-1.5"></i>Expense Ledger</a>
                    {{-- Mobile menu toggle --}}
                    <button id="nav-toggle" class="md:hidden rounded-full p-1.5 text-slate-600 hover:bg-slate-100">
                        <i class="bi bi-list text-lg"></i>
                    </button>
                </div>

                {{-- Nav links --}}
                <div id="nav-menu" class="hidden flex-col gap-2 md:flex md:flex-row md:items-center">
                    <div class="flex flex-wrap gap-1.5 text-xs font-semibold text-slate-600 sm:gap-2 sm:text-sm">
                        <a href="{{ route('dashboard') }}" class="rounded-full px-3 py-1.5 transition hover:bg-slate-100 {{ request()->routeIs('dashboard') ? 'bg-slate-950 text-white hover:bg-slate-900' : '' }}"><i class="bi bi-house mr-1"></i><span class="hidden sm:inline">Overview</span><span class="sm:hidden">Home</span></a>
                        <a href="{{ route('expenses.index', request()->query()) }}" class="rounded-full px-3 py-1.5 transition hover:bg-slate-100 {{ request()->routeIs('expenses.*') ? 'bg-slate-950 text-white hover:bg-slate-900' : '' }}"><i class="bi bi-cash-stack mr-1"></i>Expenses</a>
                        <a href="{{ route('incomes.index', request()->query()) }}" class="rounded-full px-3 py-1.5 transition hover:bg-slate-100 {{ request()->routeIs('incomes.*') ? 'bg-slate-950 text-white hover:bg-slate-900' : '' }}"><i class="bi bi-graph-up mr-1"></i>Income</a>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-slate-600 sm:gap-2 sm:text-sm">
                        <span class="hidden sm:inline text-slate-300">|</span>
                        <a href="{{ route('profile.edit') }}" class="rounded-full px-3 py-1.5 transition hover:bg-slate-100 text-slate-700"><i class="bi bi-person-circle mr-1"></i><span class="hidden sm:inline">{{ Auth::user()->name }}</span><span class="sm:hidden">Profile</span></a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="rounded-full px-3 py-1.5 transition hover:bg-slate-100 text-rose-600"><i class="bi bi-box-arrow-right mr-1"></i><span class="hidden sm:inline">Logout</span><span class="sm:hidden">Logout</span></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-3 py-5 sm:px-4 sm:py-6 lg:px-6">
        @yield('content')
    </main>

    @yield('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
    <script>
        // Mobile nav toggle
        document.getElementById('nav-toggle')?.addEventListener('click', function() {
            const menu = document.getElementById('nav-menu');
            menu.classList.toggle('hidden');
            menu.classList.toggle('flex');
        });

        if (typeof toastr !== 'undefined') {
            toastr.options = {
                "closeButton": true,
                "debug": false,
                "newestOnTop": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "preventDuplicates": false,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };

            @if(session('success'))
                toastr.success('{{ addslashes(session('success')) }}', 'Success!');
            @endif

            @if(session('error'))
                toastr.error('{{ addslashes(session('error')) }}', 'Error!');
            @endif
        }
    </script>
</body>
</html>