<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Furniture Customization') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:700|figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#FDF8F1] dark:bg-[#1a1614] text-[#3d2b1f] dark:text-[#e5d3c0]">
    <header class="fixed top-0 left-0 right-0 z-50 bg-[#FDF8F1]/90 dark:bg-[#1a1614]/90 backdrop-blur-md border-b border-[#d9c5b2] dark:border-[#3d2b1f]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="/" class="text-2xl font-serif font-bold text-[#3d2b1f] dark:text-[#f3e9dc]">
                        Furni<span class="text-[#8b5a2b] dark:text-[#c19a6b]">Craft</span>
                    </a>
                </div>

                <nav class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" 
                               class="inline-flex items-center px-4 py-2 bg-[#5d4037] text-[#fdf8f1] rounded-sm text-sm font-medium hover:bg-[#3d2b1f] transition shadow-sm">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" 
                               class="text-[#5d4037] dark:text-[#c19a6b] hover:text-[#3d2b1f] px-3 py-2 text-sm font-medium transition">
                                Log in
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" 
                                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-sm text-white bg-[#8b5a2b] hover:bg-[#5d4037] transition shadow-md">
                                    Get Started
                                </a>
                            @endif
                        @endauth
                    @endif
                </nav>
            </div>
        </div>
    </header>

    <main class="pt-24 pb-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-16">
                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-serif font-bold text-[#3d2b1f] dark:text-[#f3e9dc] mb-4">
                    Design Your Dream
                    <span class="block text-[#8b5a2b] italic">Masterpiece</span>
                </h1>
                <p class="text-xl text-[#6d4c41] dark:text-[#a89081] max-w-2xl mx-auto font-medium">
                    Artisanal craftsmanship meets modern technology. Customize and visualize your heritage pieces in real-time.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16">
                <div class="bg-[#fffcf9] dark:bg-[#251f1c] p-8 border-b-4 border-[#8b5a2b] shadow-sm hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-14 h-14 bg-[#f3e9dc] dark:bg-[#3d2b1f] rounded-full flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-[#8b5a2b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-[#3d2b1f] dark:text-[#f3e9dc] mb-3">AI Wood Scanning</h3>
                    <p class="text-[#6d4c41] dark:text-[#a89081] leading-relaxed">
                        Upload a reference and our AI identifies textures, grains, and furniture styles instantly.
                    </p>
                </div>

                <div class="bg-[#fffcf9] dark:bg-[#251f1c] p-8 border-b-4 border-[#8b5a2b] shadow-sm hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-14 h-14 bg-[#f3e9dc] dark:bg-[#3d2b1f] rounded-full flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-[#8b5a2b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-[#3d2b1f] dark:text-[#f3e9dc] mb-3">AR Workshop</h3>
                    <p class="text-[#6d4c41] dark:text-[#a89081] leading-relaxed">
                        Place your custom timber designs in your living space using advanced augmented reality.
                    </p>
                </div>

                <div class="bg-[#fffcf9] dark:bg-[#251f1c] p-8 border-b-4 border-[#8b5a2b] shadow-sm hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                    <div class="w-14 h-14 bg-[#f3e9dc] dark:bg-[#3d2b1f] rounded-full flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-[#8b5a2b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-[#3d2b1f] dark:text-[#f3e9dc] mb-3">Master Consultation</h3>
                    <p class="text-[#6d4c41] dark:text-[#a89081] leading-relaxed">
                        Connect with expert carpenters to discuss joinery, finishes, and wood selection.
                    </p>
                </div>
            </div>

            <div class="mt-32">
                <h2 class="text-3xl font-serif font-bold text-center text-[#3d2b1f] dark:text-[#f3e9dc] mb-16">The Crafting Process</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 relative">
                    <div class="text-center group">
                        <div class="w-16 h-16 bg-[#3d2b1f] text-[#f3e9dc] rounded-sm flex items-center justify-center mx-auto mb-6 text-2xl font-serif font-bold rotate-3 group-hover:rotate-0 transition-transform">
                            01
                        </div>
                        <h3 class="text-lg font-bold text-[#3d2b1f] dark:text-[#f3e9dc] mb-2">Curate</h3>
                        <p class="text-[#6d4c41] dark:text-[#a89081] text-sm px-4">Upload your inspiration or browse our timber gallery.</p>
                    </div>

                    <div class="text-center group">
                        <div class="w-16 h-16 bg-[#8b5a2b] text-white rounded-sm flex items-center justify-center mx-auto mb-6 text-2xl font-serif font-bold -rotate-3 group-hover:rotate-0 transition-transform">
                            02
                        </div>
                        <h3 class="text-lg font-bold text-[#3d2b1f] dark:text-[#f3e9dc] mb-2">Chisel</h3>
                        <p class="text-[#6d4c41] dark:text-[#a89081] text-sm px-4">Adjust dimensions and select your specific wood grain.</p>
                    </div>

                    <div class="text-center group">
                        <div class="w-16 h-16 bg-[#3d2b1f] text-[#f3e9dc] rounded-sm flex items-center justify-center mx-auto mb-6 text-2xl font-serif font-bold rotate-6 group-hover:rotate-0 transition-transform">
                            03
                        </div>
                        <h3 class="text-lg font-bold text-[#3d2b1f] dark:text-[#f3e9dc] mb-2">Visualize</h3>
                        <p class="text-[#6d4c41] dark:text-[#a89081] text-sm px-4">See the texture catch the light in your own room via AR.</p>
                    </div>

                    <div class="text-center group">
                        <div class="w-16 h-16 bg-[#8b5a2b] text-white rounded-sm flex items-center justify-center mx-auto mb-6 text-2xl font-serif font-bold -rotate-6 group-hover:rotate-0 transition-transform">
                            04
                        </div>
                        <h3 class="text-lg font-bold text-[#3d2b1f] dark:text-[#f3e9dc] mb-2">Harvest</h3>
                        <p class="text-[#6d4c41] dark:text-[#a89081] text-sm px-4">Get a detailed quote and start the physical build.</p>
                    </div>
                </div>
            </div>

            <div class="mt-32 bg-[#3d2b1f] rounded-sm p-12 text-center shadow-2xl relative overflow-hidden">
                <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: url('https://www.transparenttextures.com/patterns/wood-pattern.png');"></div>
                <h2 class="text-3xl sm:text-4xl font-serif font-bold text-[#f3e9dc] mb-4 relative z-10">Bring Nature into Your Home</h2>
                <p class="text-[#c19a6b] text-lg mb-10 max-w-2xl mx-auto relative z-10">
                    Sustainable materials, timeless designs, and the technology to get it just right.
                </p>
                @guest
                    <a href="{{ route('register') }}" 
                       class="relative z-10 inline-flex items-center px-8 py-4 bg-[#8b5a2b] text-white font-bold rounded-sm hover:bg-[#a67c52] transition shadow-lg uppercase tracking-widest text-sm">
                        Start Your Project
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" 
                       class="relative z-10 inline-flex items-center px-8 py-4 bg-[#f3e9dc] text-[#3d2b1f] font-bold rounded-sm hover:bg-white transition shadow-lg uppercase tracking-widest text-sm">
                        Enter Workspace
                    </a>
                @endguest
            </div>
        </div>
    </main>

    <footer class="bg-[#f3e9dc] dark:bg-[#120f0d] border-t border-[#d9c5b2] dark:border-[#3d2b1f] mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-xl font-serif font-bold text-[#3d2b1f] dark:text-[#f3e9dc]">
                    Furni<span class="text-[#8b5a2b]">Craft</span>
                </div>
                <div class="text-[#6d4c41] dark:text-[#a89081] text-sm italic">
                    &copy; {{ date('Y') }} Handcrafted Digital Experiences.
                </div>
            </div>
        </div>
    </footer>
</body>
</html>