<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    @vite('resources/css/app.css')

    <style>
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 5px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="bg-slate-50 font-sans text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <div class="flex h-screen overflow-hidden">

        @include('layouts.partials.sidebar')

        <div class="relative flex flex-1 flex-col overflow-y-auto overflow-x-hidden">

            @include('layouts.partials.navbar')

            <main class="w-full grow p-6">
                @yield('content')
            </main>

            <footer class="w-full bg-white p-4 text-center text-sm text-slate-500">
                &copy; {{ date('Y') }} Centry Admin. All rights reserved.
            </footer>
        </div>

    </div>

    @stack('scripts')
</body>

</html>
