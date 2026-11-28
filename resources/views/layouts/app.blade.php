<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — BuildCore Construction &amp; Supply</title>

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            DEFAULT: '#172B4D',
                            dark: '#0F1E38',
                        },
                        steel: {
                            DEFAULT: '#3B5B7A',
                        },
                        construction: {
                            DEFAULT: '#F59E0B',
                            hover: '#D97706',
                        }
                    }
                }
            }
        };
    </script>

    <!-- Custom Design System & Print CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    @stack('head')
</head>
<body class="bg-[#F5F7FA] text-[#263238] antialiased">
    <div class="app-shell min-h-screen flex">
        <!-- Mobile Sidebar Backdrop -->
        <div id="mobile-sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden"></div>

        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Main Column -->
        <div class="app-main-wrapper flex-1 flex flex-col min-w-0">
            <!-- Top Navigation Bar -->
            @include('layouts.navbar')

            <!-- Main Content Area -->
            <main class="app-content flex-1 p-4 sm:p-6 lg:p-8 max-w-[1600px] w-full mx-auto">
                @yield('content')
            </main>

            <footer class="no-print border-t border-slate-200 bg-white/70 px-6 py-3 text-xs text-slate-500 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <span>BuildCore Construction &amp; Supply Management System — Phase 1 Front-End</span>
                <span>Currency: PHP (₱) &bull; Date Format: DD/MM/YYYY</span>
            </footer>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="no-print fixed bottom-5 right-5 z-[100] flex flex-col gap-2 pointer-events-none"></div>

    <!-- Hidden Print Container for Modals / P.O. / Reports -->
    <div id="print-area"></div>

    <!-- Shared Store & Layout JS -->
    <script src="{{ asset('js/store.js') }}"></script>
    <script src="{{ asset('js/layout.js') }}"></script>

    @stack('scripts')
</body>
</html>
