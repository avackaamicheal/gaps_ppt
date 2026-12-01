<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-ivory text-espresso antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', settings('meta_title', 'Gaps Homes Nig Ltd')) — Nigerian Property & Land Sales</title>
    <meta name="description" content="@yield('meta_description', settings('meta_description', 'Secure verified land and prime residential and commercial properties across Nigeria with Gaps Homes Nig Ltd.'))">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', settings('meta_title', settings('agency_name', 'Gaps Homes Nig Ltd')))">
    <meta property="og:description" content="@yield('meta_description', settings('meta_description', 'Secure verified land and prime properties across Nigeria.'))">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('title', settings('meta_title', settings('agency_name', 'Gaps Homes Nig Ltd')))">
    <meta name="twitter:description" content="@yield('meta_description', settings('meta_description', 'Secure verified land and prime properties across Nigeria.'))">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-default.jpg'))">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full flex flex-col font-sans text-espresso bg-ivory" x-data="{ mobileMenuOpen: false }">

    <!-- Main Navigation Header (Single-row clean header inspired by reference) -->
    <header class="bg-white border-b border-sand/70 sticky top-0 z-30 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20 gap-4">
                <!-- Brand / Agent Logo -->
                <div class="flex items-center shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-espresso-dark to-terracotta-dark flex items-center justify-center text-ivory shadow-md shadow-espresso/20 group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6 text-sand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <span class="block text-base sm:text-lg font-bold text-espresso-dark tracking-tight leading-tight group-hover:text-terracotta-dark transition-colors">
                                {{ settings('agency_name', 'Gaps Homes Nig Ltd') }}
                            </span>
                            <span class="block text-[11px] font-medium text-espresso/60 uppercase tracking-wider">
                                {{ settings('agent_title', 'Independent Real Estate Consultant') }}
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Nav Links -->
                <nav class="hidden lg:flex items-center gap-7 text-sm font-medium text-espresso/75">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-terracotta-dark font-semibold' : 'hover:text-espresso-dark' }} transition-colors">Home</a>
                    <a href="{{ route('properties.index') }}" class="{{ request()->routeIs('properties.*') ? 'text-terracotta-dark font-semibold' : 'hover:text-espresso-dark' }} transition-colors">Properties</a>
                    <a href="{{ route('home') }}#about" class="hover:text-espresso-dark transition-colors">About</a>
                    <a href="{{ route('home') }}#contact" class="hover:text-espresso-dark transition-colors">Contact</a>
                </nav>

                <!-- Header Contact & Primary CTA -->
                <div class="hidden md:flex items-center gap-4">
                    <div class="hidden xl:flex items-center gap-4 text-xs font-medium text-espresso/75">
                        <a href="tel:{{ preg_replace('/[^\+0-9]/', '', settings('phone', '+234 800 000 0000')) }}" class="hover:text-terracotta-dark transition-colors flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ settings('phone', '+234 800 000 0000') }}</span>
                        </a>
                        <a href="mailto:{{ settings('email', 'info@gapshomesnig.com') }}" class="hover:text-terracotta-dark transition-colors flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-terracotta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>{{ settings('email', 'info@gapshomesnig.com') }}</span>
                        </a>
                    </div>

                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', settings('whatsapp_number', '2348000000000')) }}?text={{ urlencode('Hello, I am interested in inspecting a property') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold bg-terracotta text-white shadow-sm hover:bg-terracotta-dark transition-all">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        Schedule Inspection
                    </a>
                </div>

                <!-- Mobile menu button -->
                <div class="flex items-center lg:hidden">
                    <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-lg text-espresso/70 hover:text-espresso-dark hover:bg-ivory focus:outline-hidden">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu dropdown -->
        <div x-show="mobileMenuOpen" x-cloak class="lg:hidden border-t border-sand/60 bg-white px-4 pt-2 pb-6 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('home') ? 'text-terracotta-dark bg-ivory font-semibold' : 'text-espresso hover:bg-ivory' }}">Home</a>
            <a href="{{ route('properties.index') }}" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-base font-medium {{ request()->routeIs('properties.*') ? 'text-terracotta-dark bg-ivory font-semibold' : 'text-espresso hover:bg-ivory' }}">Properties</a>
            <a href="{{ route('home') }}#about" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-base font-medium text-espresso hover:bg-ivory">About</a>
            <a href="{{ route('home') }}#contact" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-md text-base font-medium text-espresso hover:bg-ivory">Contact</a>
            <div class="pt-3 border-t border-sand/50 flex flex-col gap-2">
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', settings('whatsapp_number', '2348000000000')) }}?text={{ urlencode('Hello, I am interested in your properties') }}" target="_blank" rel="noopener noreferrer" class="w-full text-center py-2.5 px-4 rounded-lg bg-terracotta hover:bg-terracotta-dark text-white font-semibold text-sm transition-colors">
                    Schedule Inspection
                </a>
                <a href="tel:{{ preg_replace('/[^\+0-9]/', '', settings('phone', '+234 800 000 0000')) }}" class="w-full text-center py-2.5 px-4 rounded-lg border border-sand text-espresso font-semibold text-sm hover:bg-ivory transition-colors">
                    Call: {{ settings('phone', '+234 800 000 0000') }}
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Public Footer (30% Secondary Dark Anchor) -->
    <footer class="bg-espresso-dark text-sand/80 mt-20 border-t border-espresso">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-terracotta flex items-center justify-center text-white font-bold">
                            {{ strtoupper(substr(settings('agency_name', 'Gaps Homes Nig Ltd'), 0, 1)) }}
                        </div>
                        <span class="text-lg font-bold text-ivory">{{ settings('agency_name', 'Gaps Homes Nig Ltd') }}</span>
                    </div>
                    <p class="text-sm text-sand/75 max-w-md leading-relaxed">
                        {{ settings('about_narrative', 'Dedicated to providing verified, high-value land, residential, and commercial property investment advisory in Lagos, Abuja, and high-growth locations across Nigeria.') }}
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <span class="inline-flex items-center gap-1.5 text-xs text-sand font-medium bg-espresso/90 px-3 py-1 rounded-full border border-terracotta/40">
                            Verified Titles & Due Diligence Advisory
                        </span>
                    </div>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-ivory uppercase tracking-wider mb-4">Quick Navigation</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-terracotta transition-colors">Home</a></li>
                        <li><a href="{{ route('properties.index') }}" class="hover:text-terracotta transition-colors">Property Showcase</a></li>
                        <li><a href="{{ route('home') }}#about" class="hover:text-terracotta transition-colors">About the Agent</a></li>
                        <li><a href="{{ route('home') }}#contact" class="hover:text-terracotta transition-colors">Contact & Enquiries</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-semibold text-ivory uppercase tracking-wider mb-4">Direct Contact</h4>
                    <ul class="space-y-2.5 text-sm text-sand/75">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-terracotta shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ settings('phone', '+234 800 000 0000') }}</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-terracotta shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>{{ settings('email', 'info@gapshomesnig.com') }}</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-terracotta shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            </svg>
                            <span>{{ settings('office_address', 'Lekki Phase 1, Lagos, Nigeria') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Disclaimer and Bottom Copyright -->
            <div class="pt-8 border-t border-espresso text-xs text-sand/60 flex flex-col md:flex-row justify-between items-center gap-4">
                <p>&copy; {{ date('Y') }} {{ settings('agency_name', 'Gaps Homes Nig Ltd') }}. All rights reserved.</p>
                <p class="text-center md:text-right max-w-xl">
                    Disclaimer: All property descriptions, titles, plot dimensions, and pricing are for guidance purposes and verified during the physical inspection and documentation stages.
                </p>
                <div>
                    <a href="{{ route('admin.login') }}" class="text-sand/50 hover:text-sand transition-colors">Agent Portal</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
