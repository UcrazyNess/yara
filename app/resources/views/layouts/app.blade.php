<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    dir="rtl"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F7F5F0" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#070D18" media="(prefers-color-scheme: dark)">
    <meta name="description" content="سامانه حقوقی یارا">

    <title>{{ $title ?? config('app.name', 'Yara') }}</title>

    {{-- جلوگیری از پرش رنگ هنگام بارگذاری: تم قبل از رندر اعمال می‌شود --}}
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('theme');
                var dark = saved
                    ? saved === 'dark'
                    : window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle('dark', dark);
            } catch (e) {}
        })();
    </script>

<script src="https://cdn.jsdelivr.net/npm/socket.io-client@4.7.1/dist/socket.io.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.2.3/dist/echo.iife.js"></script>
@vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
</head>

<body class="antialiased bg-background text-foreground">

    {{-- Background decoration --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none" aria-hidden="true">

        <div class="absolute -top-48 -right-48 w-[600px] h-[600px]
                    rounded-full bg-primary/15 dark:bg-primary/10
                    blur-[150px]"></div>

        <div class="absolute -bottom-48 -left-48 w-[600px] h-[600px]
                    rounded-full bg-primary/10 dark:bg-primary/5
                    blur-[150px]"></div>

        <div class="absolute top-1/2 left-1/2
                    -translate-x-1/2 -translate-y-1/2
                    w-[500px] h-[500px] rounded-full
                    bg-primary/5 dark:bg-primary/[0.04]
                    blur-[120px]"></div>

        <div class="absolute inset-0 bg-grid"></div>

    </div>

    {{-- Application --}}
    <div class="relative z-10 min-h-screen">
        {{ $slot }}
    </div>

    @livewireScripts

</body>
</html>
