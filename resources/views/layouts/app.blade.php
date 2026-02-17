<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — FORM Studio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Text:ital@0;1&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        char: { 800: '#2C2C2C', 900: '#1A1A1A', 950: '#0F0F0F' },
                        terra: { 400: '#C47A5A', 500: '#B06840', 600: '#955636' },
                        warm: { 50: '#FAF8F5', 100: '#F5F0EA', 200: '#EBE3D8' },
                    },
                    fontFamily: {
                        serif: ['DM Serif Text', 'Georgia', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-warm-50 text-char-800 font-sans antialiased">
    <header class="border-b border-warm-200 bg-warm-50/95 backdrop-blur-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="{{ route('home') }}" class="text-xl tracking-[0.3em] uppercase font-medium text-char-900">Form</a>
                <nav class="hidden md:flex items-center gap-8">
                    <a href="{{ route('work.index') }}" class="text-sm tracking-wide text-char-800/70 hover:text-terra-500 transition">Work</a>
                    <a href="{{ route('services') }}" class="text-sm tracking-wide text-char-800/70 hover:text-terra-500 transition">Services</a>
                    <a href="{{ route('about') }}" class="text-sm tracking-wide text-char-800/70 hover:text-terra-500 transition">About</a>
                    <a href="{{ route('blog.index') }}" class="text-sm tracking-wide text-char-800/70 hover:text-terra-500 transition">Insights</a>
                    <a href="{{ route('contact') }}" class="text-sm tracking-wide text-char-800/70 hover:text-terra-500 transition">Contact</a>
                </nav>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-char-950 text-warm-200 mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid md:grid-cols-4 gap-12">
                <div>
                    <div class="text-lg tracking-[0.3em] uppercase font-medium text-white mb-4">Form</div>
                    <p class="text-sm text-warm-200/50 leading-relaxed">Architecture and interior design practice based in Melbourne, Australia.</p>
                </div>
                <div>
                    <h4 class="text-xs uppercase tracking-[0.15em] text-warm-200/30 mb-4">Studio</h4>
                    <ul class="space-y-2 text-sm text-warm-200/50">
                        <li><a href="{{ route('work.index') }}" class="hover:text-terra-400 transition">Work</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-terra-400 transition">Services</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-terra-400 transition">About</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-terra-400 transition">Insights</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs uppercase tracking-[0.15em] text-warm-200/30 mb-4">Contact</h4>
                    <div class="space-y-2 text-sm text-warm-200/50">
                        <p>Level 2, 180 Flinders Lane</p>
                        <p>Melbourne VIC 3000</p>
                        <p class="pt-2">hello@formstudio.com.au</p>
                        <p>+61 3 9000 4200</p>
                    </div>
                </div>
                <div>
                    <h4 class="text-xs uppercase tracking-[0.15em] text-warm-200/30 mb-4">Follow</h4>
                    <ul class="space-y-2 text-sm text-warm-200/50">
                        <li><a href="#" class="hover:text-terra-400 transition">Instagram</a></li>
                        <li><a href="#" class="hover:text-terra-400 transition">LinkedIn</a></li>
                        <li><a href="#" class="hover:text-terra-400 transition">Pinterest</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/10 mt-12 pt-8">
                <p class="text-xs text-warm-200/30">&copy; {{ date('Y') }} FORM Studio Pty Ltd. ABN 12 345 678 901. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
