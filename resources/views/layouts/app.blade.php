<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Aashura - Honouring the sacrifice of Imam Hussain (AS) at Karbala on the 10th of Muharram">
    <title>@yield('title', 'Aashura - The Sacrifice of Karbala')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,700;0,800;0,900;1,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f7fafc] text-[#000000e6] antialiased">

    {{-- Navigation --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-[#f7fafc]/80 backdrop-blur-xl border-b border-gray-200/50">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-[#004370] rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold text-sm font-[Playfair_Display]">A</span>
                    </div>
                    <span class="text-xl font-bold tracking-tight">Aashura</span>
                </a>

                <div class="hidden md:flex items-center gap-8">
                    <a href="/#about" class="text-sm font-medium text-[#666] hover:text-[#000000e6] transition-colors">About</a>
                    <a href="/#events" class="text-sm font-medium text-[#666] hover:text-[#000000e6] transition-colors">Events</a>
                    <a href="/#figures" class="text-sm font-medium text-[#666] hover:text-[#000000e6] transition-colors">Key Figures</a>
                    <a href="/#lessons" class="text-sm font-medium text-[#666] hover:text-[#000000e6] transition-colors">Lessons</a>
                    <a href="/#timeline" class="text-sm font-medium text-[#666] hover:text-[#000000e6] transition-colors">Timeline</a>
                    <a href="/calendar" class="text-sm font-medium text-[#666] hover:text-[#000000e6] transition-colors">Calendar</a>
                </div>

                <a href="/#about" class="hidden md:inline-flex items-center px-5 py-2.5 bg-[#004370] text-white text-sm font-semibold rounded-full hover:bg-[#003359] transition-colors">
                    Learn More
                </a>

                {{-- Mobile menu button --}}
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100">
            <div class="px-6 py-4 space-y-3">
                <a href="/#about" class="block text-sm font-medium text-[#666] hover:text-[#000000e6]">About</a>
                <a href="/#events" class="block text-sm font-medium text-[#666] hover:text-[#000000e6]">Events</a>
                <a href="/#figures" class="block text-sm font-medium text-[#666] hover:text-[#000000e6]">Key Figures</a>
                <a href="/#lessons" class="block text-sm font-medium text-[#666] hover:text-[#000000e6]">Lessons</a>
                <a href="/#timeline" class="block text-sm font-medium text-[#666] hover:text-[#000000e6]">Timeline</a>
                <a href="/calendar" class="block text-sm font-medium text-[#666] hover:text-[#000000e6]">Calendar</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-[#0a1628] text-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16 lg:py-20">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 lg:gap-16">
                <div class="md:col-span-1">
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-9 h-9 bg-white/10 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold text-sm font-[Playfair_Display]">A</span>
                        </div>
                        <span class="text-xl font-bold">Aashura</span>
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed">
                        Honouring the sacrifice of Imam Hussain (AS) and preserving the legacy of Karbala for generations to come.
                    </p>
                </div>

                <div>
                    <h4 class="text-sm font-semibold mb-4 text-gray-300">Learn</h4>
                    <ul class="space-y-3">
                        <li><a href="/#about" class="text-sm text-gray-400 hover:text-white transition-colors">About Karbala</a></li>
                        <li><a href="/#events" class="text-sm text-gray-400 hover:text-white transition-colors">Events of Ashura</a></li>
                        <li><a href="/#timeline" class="text-sm text-gray-400 hover:text-white transition-colors">Timeline</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold mb-4 text-gray-300">People</h4>
                    <ul class="space-y-3">
                        <li><a href="/#figures" class="text-sm text-gray-400 hover:text-white transition-colors">Imam Hussain (AS)</a></li>
                        <li><a href="/#figures" class="text-sm text-gray-400 hover:text-white transition-colors">Companions</a></li>
                        <li><a href="/#figures" class="text-sm text-gray-400 hover:text-white transition-colors">Family of the Prophet</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold mb-4 text-gray-300">Legacy</h4>
                    <ul class="space-y-3">
                        <li><a href="/#lessons" class="text-sm text-gray-400 hover:text-white transition-colors">Lessons of Karbala</a></li>
                        <li><a href="/#lessons" class="text-sm text-gray-400 hover:text-white transition-colors">Quotes</a></li>
                        <li><a href="/#lessons" class="text-sm text-gray-400 hover:text-white transition-colors">Commemoration</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-16 pt-8 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-sm text-gray-500">&copy; {{ date('Y') }} Aashura. In the memory of Imam Hussain (AS).</p>
                <p class="text-sm text-gray-500 italic">"Surely, every day is Ashura and every land is Karbala."</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });

        document.querySelectorAll('a[href^="#"], a[href^="/#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                const isHashOnly = href.startsWith('#');
                const hash = isHashOnly ? href : href.substring(href.indexOf('#'));
                const target = document.querySelector(hash);

                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    document.getElementById('mobile-menu')?.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>
