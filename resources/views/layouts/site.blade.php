<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Waltham Insurance Brokers Ltd - Innovative collaborative solutions for risk management and insurance broking in Nigeria.">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Waltham Insurance Brokers Ltd')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-gray-50">

    @php
        $aboutDropdownRoutes = ['about', 'what-we-do', 'vision-mission', 'directors', 'management'];
        $aboutDropdownItems = [
            ['route' => 'about',          'label' => 'About Us'],
            ['route' => 'what-we-do',     'label' => 'What We Do'],
            ['route' => 'vision-mission', 'label' => 'Vision & Mission'],
            ['route' => 'directors',      'label' => 'Directors'],
            ['route' => 'management',     'label' => 'Management'],
        ];
        $topNavItems = [
            ['route' => 'home',     'label' => 'Home'],
            ['route' => 'services', 'label' => 'Services'],
            ['route' => 'proposal', 'label' => 'Proposal'],
            ['route' => 'contact',  'label' => 'Contact'],
        ];
        $allMobileItems = array_merge(
            [['route' => 'home', 'label' => 'Home']],
            $aboutDropdownItems,
            [
                ['route' => 'services', 'label' => 'Services'],
                ['route' => 'proposal', 'label' => 'Proposal'],
                ['route' => 'contact',  'label' => 'Contact'],
            ]
        );
        $aboutActive = request()->routeIs($aboutDropdownRoutes);
    @endphp

    {{-- Navigation --}}
    <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
         x-data="{ scrolled: false, mobileMenu: false, aboutOpen: false }"
         x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 50 })"
         :class="scrolled ? 'bg-white shadow-lg' : 'bg-primary/95 backdrop-blur-sm'">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center flex-shrink-0">
                    <img src="{{ asset('logo.png') }}" alt="Waltham Insurance Brokers Ltd" class="h-12 md:h-14 w-auto">
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden lg:flex items-center space-x-1">

                    {{-- Home --}}
                    <a href="{{ route('home') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200
                              {{ request()->routeIs('home') ? 'text-accent font-semibold' : '' }}"
                       :class="scrolled
                           ? '{{ request()->routeIs('home') ? '' : 'text-gray-700 hover:text-primary hover:bg-gray-100' }}'
                           : '{{ request()->routeIs('home') ? '' : 'text-gray-100 hover:text-white hover:bg-white/10' }}'">
                        Home
                    </a>

                    {{-- About Dropdown --}}
                    <div class="relative" x-data @click.outside="aboutOpen = false">
                        <button @click="aboutOpen = !aboutOpen"
                                :aria-expanded="aboutOpen.toString()"
                                aria-haspopup="true"
                                aria-controls="about-dropdown"
                                class="flex items-center gap-1 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200
                                       {{ $aboutActive ? 'text-accent font-semibold' : '' }}"
                                :class="scrolled
                                    ? '{{ $aboutActive ? '' : 'text-gray-700 hover:text-primary hover:bg-gray-100' }}'
                                    : '{{ $aboutActive ? '' : 'text-gray-100 hover:text-white hover:bg-white/10' }}'">
                            About
                            <svg class="w-4 h-4 transition-transform duration-200" :class="aboutOpen ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div id="about-dropdown"
                             x-show="aboutOpen" x-cloak
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-100 py-1 z-10">
                            @foreach ($aboutDropdownItems as $item)
                                <a href="{{ route($item['route']) }}"
                                   @click="aboutOpen = false"
                                   class="block px-4 py-2 text-sm transition-colors duration-150
                                          {{ request()->routeIs($item['route']) ? 'text-accent font-semibold bg-primary-50' : 'text-gray-700 hover:text-primary hover:bg-gray-50' }}">
                                    {{ $item['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Remaining top-level items (Services, Proposal, Contact) --}}
                    @foreach (array_slice($topNavItems, 1) as $item)
                        <a href="{{ route($item['route']) }}"
                           class="px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200
                                  {{ request()->routeIs($item['route']) ? 'text-accent font-semibold' : '' }}"
                           :class="scrolled
                               ? '{{ request()->routeIs($item['route']) ? '' : 'text-gray-700 hover:text-primary hover:bg-gray-100' }}'
                               : '{{ request()->routeIs($item['route']) ? '' : 'text-gray-100 hover:text-white hover:bg-white/10' }}'">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>

                {{-- Mobile Menu Button --}}
                <button @click="mobileMenu = !mobileMenu"
                        :aria-expanded="mobileMenu.toString()"
                        aria-label="Toggle navigation menu"
                        aria-controls="mobile-menu"
                        class="lg:hidden p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-accent"
                        :class="scrolled ? 'text-primary' : 'text-white'">
                    <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu"
             x-show="mobileMenu" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden bg-white shadow-xl border-t">
            <div class="px-4 py-3 space-y-1">
                @foreach ($allMobileItems as $item)
                    <a href="{{ route($item['route']) }}"
                       @click="mobileMenu = false"
                       class="block px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200
                              {{ request()->routeIs($item['route']) ? 'text-accent bg-primary-50 font-semibold' : 'text-gray-700 hover:text-primary hover:bg-gray-50' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </nav>

    {{-- Page Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                {{-- Company Info --}}
                <div>
                    <div class="mb-4">
                        <img src="{{ asset('logo.png') }}" alt="Waltham Insurance Brokers Ltd" class="h-12 w-auto brightness-0 invert">
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed">Providing innovative collaborative solutions to various strategic sectors of the Nigerian economy since 1990.</p>
                </div>

                {{-- Quick Links --}}
                <div>
                    <h3 class="text-white font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-accent transition-colors">About Us</a></li>
                        <li><a href="{{ route('what-we-do') }}" class="hover:text-accent transition-colors">What We Do</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-accent transition-colors">Our Services</a></li>
                        <li><a href="{{ route('directors') }}" class="hover:text-accent transition-colors">Board of Directors</a></li>
                        <li><a href="{{ route('management') }}" class="hover:text-accent transition-colors">Management</a></li>
                    </ul>
                </div>

                {{-- Services --}}
                <div>
                    <h3 class="text-white font-semibold mb-4">Our Services</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('services') }}" class="hover:text-accent transition-colors">Group Life Assurance</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-accent transition-colors">Fire & Special Perils</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-accent transition-colors">Motor Insurance</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-accent transition-colors">Marine Hull & Cargo</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-accent transition-colors">Public Liability</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h3 class="text-white font-semibold mb-4">Contact Us</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start space-x-2">
                            <svg class="w-5 h-5 text-accent flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>27, Mahatma Ghandi Street, off Lord Lugard Street, Area 11, Garki, FCT, Abuja.</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>08036613580, 08067713959</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>info@waltham.com.ng</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-10 pt-6 text-center text-sm text-gray-500">
                <p>&copy; {{ date('Y') }} Waltham Insurance Brokers Ltd. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    {{-- Scroll animations --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

            document.querySelectorAll('.fade-in, .slide-left, .slide-right').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
</body>
</html>