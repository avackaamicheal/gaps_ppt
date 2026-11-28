@extends('layouts.public')

@section('title', settings('meta_title', 'Gaps Homes Nig Ltd — Verified Land & Properties in Nigeria'))

@section('content')
<!-- Hero Section (Reference Screenshot Layout + Architectural Backdrop + Terracotta Scrim) -->
<section class="relative bg-espresso-dark text-white overflow-hidden py-24 lg:py-32">
    <!-- Full-bleed architectural twilight backdrop -->
    <img src="{{ asset('images/hero-property.jpg') }}"
         alt="Luxury residential property at twilight"
         class="absolute inset-0 w-full h-full object-cover object-center">

    <!-- Directional Espresso-to-Terracotta scrim for text contrast & palette harmony -->
    <div class="absolute inset-0 bg-gradient-to-r from-espresso-dark/95 via-espresso/80 to-terracotta-dark/45"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-espresso-dark/70 via-transparent to-espresso-dark/30"></div>
    <div class="absolute -top-40 -right-40 w-[30rem] h-[30rem] bg-terracotta/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <!-- 5-Star Trust Badge -->
            <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-terracotta/15 border border-terracotta/40 text-sand text-xs font-semibold uppercase tracking-wider mb-6">
                <span class="text-terracotta tracking-tighter">★★★★★</span>
                <span>{{ settings('agency_name', 'Gaps Homes Nig Ltd') }} • Direct Independent Advisory</span>
            </div>

            <!-- Two-Tone Hero Headline -->
            @php
                $headline = settings('homepage_headline', 'Secure Verified Land & Prime Properties Across Nigeria.');
                $words = explode(' ', trim($headline));
                $splitPoint = max(1, (int) ceil(count($words) / 2));
                $headlineTop = implode(' ', array_slice($words, 0, $splitPoint));
                $headlineAccent = implode(' ', array_slice($words, $splitPoint));
            @endphp
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight mb-6">
                <span class="block text-white">{{ $headlineTop }}</span>
                @if ($headlineAccent !== '')
                    <span class="block text-terracotta">{{ $headlineAccent }}</span>
                @endif
            </h1>

            <p class="text-lg sm:text-xl text-sand/85 leading-relaxed mb-8 max-w-2xl">
                {{ settings('homepage_subheadline', 'Partner with an independent real estate professional who prioritizes thorough legal due diligence, authentic documentation, and transparent property acquisition.') }}
            </p>

            <!-- Dual CTAs -->
            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('properties.index') }}" class="px-6 py-3.5 rounded-xl bg-terracotta hover:bg-terracotta-dark text-white font-semibold text-base shadow-lg shadow-espresso-dark/40 transition-all flex items-center gap-2">
                    Browse Verified Properties
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </a>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', settings('whatsapp_number', '2348000000000')) }}?text={{ urlencode('Hello Victor, I would like to consult on available properties') }}" target="_blank" rel="noopener noreferrer" class="px-6 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-xs border border-sand/35 text-ivory font-semibold text-base transition-all flex items-center gap-2">
                    <svg class="w-4 h-4 fill-current text-terracotta" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    Direct WhatsApp Chat
                </a>
            </div>

            <!-- Key Trust Metrics Strip -->
            <div class="mt-14 pt-10 border-t border-sand/20 grid grid-cols-2 sm:grid-cols-3 gap-6">
                <div>
                    <p class="text-3xl font-extrabold text-terracotta">100%</p>
                    <p class="text-xs text-sand/75 mt-1 uppercase tracking-wider">Title Pre-Screening</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-terracotta">Direct</p>
                    <p class="text-xs text-sand/75 mt-1 uppercase tracking-wider">Agent Access</p>
                </div>
                <div>
                    <p class="text-3xl font-extrabold text-terracotta">Lagos &amp; Beyond</p>
                    <p class="text-xs text-sand/75 mt-1 uppercase tracking-wider">Prime Growth Hubs</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Category Quick Filter Navigation -->
<section class="py-12 bg-white border-b border-sand/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-lg font-bold text-espresso-dark">Explore by Category</h2>
            <a href="{{ route('properties.index') }}" class="text-xs font-bold text-terracotta-dark hover:text-terracotta transition-colors">
                View All Categories &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($categories as $cat)
                <a href="{{ route('properties.index', ['category' => $cat->slug]) }}"
                   class="p-6 rounded-2xl bg-ivory/75 border border-sand/80 hover:border-terracotta hover:shadow-md transition-all group">
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2.5 py-1 rounded-md text-2xs font-extrabold uppercase {{ $cat->slug === 'land' ? 'bg-espresso text-ivory' : 'bg-sand text-espresso-dark' }}">
                            {{ $cat->name }}
                        </span>
                        <span class="text-xs font-mono font-bold text-espresso/55 group-hover:text-terracotta-dark">
                            {{ $cat->properties_count }} Available
                        </span>
                    </div>
                    <h3 class="text-base font-bold text-espresso-dark group-hover:text-terracotta-dark transition-colors">
                        Verified {{ $cat->name }} Listings
                    </h3>
                    <p class="text-xs text-espresso/65 mt-1.5 line-clamp-2">
                        {{ $cat->description }}
                    </p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Dynamic Property Showcase Section (60% Dominant Ivory Canvas) -->
<section id="featured" class="py-20 bg-ivory">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div>
                <span class="text-xs font-bold text-terracotta-dark uppercase tracking-widest">Selected Inventory</span>
                <h2 class="text-3xl font-bold text-espresso-dark mt-1">Featured Properties &amp; Land</h2>
                <p class="text-sm text-espresso/70 mt-2 max-w-xl">
                    Hand-picked opportunities vetted for authentic documentation, immediate possession, and high capital growth.
                </p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="{{ route('properties.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-espresso hover:bg-terracotta text-white text-xs font-bold transition-colors">
                    Explore Full Inventory &rarr;
                </a>
            </div>
        </div>

        @if ($featuredProperties->isEmpty())
            <div class="p-12 text-center bg-white rounded-3xl border border-sand/80">
                <p class="text-sm text-espresso/70">New verified properties are currently in preparation. Check back shortly!</p>
            </div>
        @else
            <!-- Dynamic Grid of Properties -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($featuredProperties as $prop)
                    <article class="bg-white rounded-2xl border border-sand/80 hover:border-terracotta/60 overflow-hidden shadow-xs hover:shadow-xl transition-all flex flex-col group">
                        <a href="{{ route('properties.show', $prop->slug) }}" class="relative block h-56 bg-espresso-dark overflow-hidden">
                            @if ($prop->cover_url)
                                <img src="{{ $prop->cover_url }}" alt="{{ $prop->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-espresso text-sand/60 text-xs font-bold">
                                    Photo Pending
                                </div>
                            @endif

                            <div class="absolute top-3 left-3 flex gap-1.5">
                                <span class="px-2.5 py-1 rounded-md text-2xs font-extrabold uppercase text-white {{ $prop->isLand() ? 'bg-espresso' : 'bg-terracotta-dark' }}">
                                    {{ $prop->category->name }}
                                </span>
                            </div>

                            <span class="absolute bottom-3 right-3 px-2 py-0.5 rounded text-3xs font-mono font-bold bg-espresso-dark/85 text-ivory">
                                {{ $prop->reference }}
                            </span>
                        </a>

                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-xs text-espresso/65 mb-1">
                                    {{ $prop->neighbourhood }}, {{ $prop->state }}
                                </p>
                                <h3 class="text-base font-bold text-espresso-dark group-hover:text-terracotta-dark transition-colors line-clamp-2">
                                    <a href="{{ route('properties.show', $prop->slug) }}">
                                        {{ $prop->title }}
                                    </a>
                                </h3>
                                <p class="text-xs text-espresso/70 mt-2 line-clamp-2">
                                    {{ $prop->description }}
                                </p>
                            </div>

                            <div class="mt-4 pt-4 border-t border-sand/50 flex items-center justify-between">
                                <div>
                                    <span class="block text-3xs uppercase font-semibold text-espresso/50">Asking Price</span>
                                    <span class="text-base font-black text-espresso-dark font-mono">
                                        {{ $prop->formatted_price }}
                                    </span>
                                </div>
                                <a href="{{ route('properties.show', $prop->slug) }}" class="text-xs font-bold text-terracotta-dark hover:text-terracotta transition-colors">
                                    View Details &rarr;
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- Verified Client Endorsements & Trust Showcase (30% Secondary Dark Anchor) -->
@if (isset($testimonials) && $testimonials->isNotEmpty())
<section class="py-20 bg-espresso-dark text-white relative overflow-hidden border-t border-espresso">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#E3CCAF_1px,transparent_1px)] [background-size:20px_20px]"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="text-xs font-bold text-terracotta uppercase tracking-widest">Client Trust &amp; Proven Results</span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-ivory mt-2">Verified Client Endorsements</h2>
            <p class="text-sm text-sand/75 mt-3 leading-relaxed">
                Read genuine feedback from diaspora investors, commercial developers, and Nigerian families who secured verified properties through our advisory.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($testimonials as $testimonial)
                <div class="p-8 rounded-2xl bg-espresso/75 border border-sand/20 backdrop-blur-xs flex flex-col justify-between hover:border-terracotta/60 transition-all shadow-xl group">
                    <div>
                        <!-- Rating Stars -->
                        <div class="flex items-center gap-1 text-terracotta text-lg mb-4">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $testimonial->rating)
                                    <span>★</span>
                                @else
                                    <span class="text-sand/25">★</span>
                                @endif
                            @endfor
                            <span class="ml-2 text-xs font-mono font-bold text-sand/70">({{ $testimonial->rating }}.0)</span>
                        </div>

                        <!-- Quote -->
                        <blockquote class="text-sm text-ivory/90 leading-relaxed italic mb-6">
                            "{{ $testimonial->content }}"
                        </blockquote>
                    </div>

                    <div class="pt-6 border-t border-sand/15 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-terracotta/25 text-terracotta border border-terracotta/40 flex items-center justify-center font-bold text-sm">
                                {{ strtoupper(substr($testimonial->client_name, 0, 1)) }}
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-ivory">{{ $testimonial->client_name }}</h4>
                                <p class="text-2xs text-sand/70">
                                    {{ $testimonial->client_role_or_title ?? 'Verified Client' }}
                                    @if ($testimonial->client_location)
                                        • <span class="text-sand/55">{{ $testimonial->client_location }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        @if ($testimonial->property)
                            <span class="hidden sm:inline-block px-2.5 py-1 rounded text-3xs font-mono font-bold bg-espresso-dark text-terracotta border border-sand/20" title="{{ $testimonial->property->title }}">
                                {{ $testimonial->property->reference }}
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- About the Agent Section -->
<section id="about" class="py-20 bg-white border-t border-sand/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5">
                <div class="relative">
                    <div class="w-full aspect-4/5 rounded-2xl bg-gradient-to-tr from-espresso-dark to-terracotta-dark flex flex-col justify-end p-8 text-white shadow-xl overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-t from-espresso-dark via-espresso/40 to-transparent"></div>
                        <div class="relative z-10">
                            <span class="px-3 py-1 rounded-full bg-terracotta/25 border border-terracotta/40 text-sand text-xs font-semibold uppercase tracking-wider">
                                Independent Advisor
                            </span>
                            <h3 class="text-2xl font-bold mt-2 text-ivory">{{ settings('agent_name', 'Victor Akande') }}</h3>
                            <p class="text-sm text-sand/85 mt-1">{{ settings('agent_title', 'Real Estate Investment & Property Advisory') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 space-y-6">
                <div>
                    <span class="text-xs font-bold text-terracotta-dark uppercase tracking-widest">Why Work Directly With An Independent Agent</span>
                    <h2 class="text-3xl font-bold text-espresso-dark mt-1">Personal Integrity, Thorough Due Diligence</h2>
                </div>

                <p class="text-espresso/80 leading-relaxed">
                    {{ settings('about_narrative', 'Navigating property acquisition in Nigeria requires transparency, title validation, and direct communication. As an independent real estate agent, I offer personalized guidance without multi-layered agency bureaucracy.') }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="p-4 rounded-xl bg-ivory/75 border border-sand/80">
                        <div class="w-8 h-8 rounded-lg bg-sand/60 text-terracotta-dark flex items-center justify-center font-bold mb-3">
                            ✓
                        </div>
                        <h4 class="font-bold text-espresso-dark text-sm">Verified Documentation</h4>
                        <p class="text-xs text-espresso/65 mt-1">Every property is inspected against official land records and survey plans.</p>
                    </div>

                    <div class="p-4 rounded-xl bg-ivory/75 border border-sand/80">
                        <div class="w-8 h-8 rounded-lg bg-sand/60 text-terracotta-dark flex items-center justify-center font-bold mb-3">
                            ✓
                        </div>
                        <h4 class="font-bold text-espresso-dark text-sm">Direct Seller Access</h4>
                        <p class="text-xs text-espresso/65 mt-1">No middlemen chains; straightforward price and terms negotiation.</p>
                    </div>

                    <div class="p-4 rounded-xl bg-ivory/75 border border-sand/80">
                        <div class="w-8 h-8 rounded-lg bg-sand/60 text-terracotta-dark flex items-center justify-center font-bold mb-3">
                            ✓
                        </div>
                        <h4 class="font-bold text-espresso-dark text-sm">Physical Site Inspections</h4>
                        <p class="text-xs text-espresso/65 mt-1">Coordinated site visits with prompt meeting point arrangements.</p>
                    </div>

                    <div class="p-4 rounded-xl bg-ivory/75 border border-sand/80">
                        <div class="w-8 h-8 rounded-lg bg-sand/60 text-terracotta-dark flex items-center justify-center font-bold mb-3">
                            ✓
                        </div>
                        <h4 class="font-bold text-espresso-dark text-sm">Post-Acquisition Support</h4>
                        <p class="text-xs text-espresso/65 mt-1">Guidance on perfection of titles and site possession security.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Direct Contact Section -->
<section id="contact" class="py-20 bg-espresso-dark text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-terracotta-dark/45 to-espresso rounded-3xl p-8 sm:p-12 border border-sand/20 shadow-2xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div>
                    <span class="text-xs font-bold text-terracotta uppercase tracking-widest">Get In Touch</span>
                    <h2 class="text-3xl sm:text-4xl font-extrabold mt-1 text-ivory">Ready to Inspect or Enquire?</h2>
                    <p class="text-sand/85 mt-3 text-base leading-relaxed">
                        Call or send a WhatsApp message today for instant responses regarding verified lands and buildings currently available.
                    </p>

                    <div class="mt-8 space-y-3 text-sm">
                        <div class="flex items-center gap-3 text-ivory/90">
                            <span class="w-8 h-8 rounded-lg bg-terracotta/25 text-terracotta flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </span>
                            <span>Phone: {{ settings('phone', '+234 800 000 0000') }}</span>
                        </div>
                        <div class="flex items-center gap-3 text-ivory/90">
                            <span class="w-8 h-8 rounded-lg bg-terracotta/25 text-terracotta flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                </svg>
                            </span>
                            <span>WhatsApp: {{ settings('whatsapp_number', '+234 800 000 0000') }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 lg:justify-end">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', settings('whatsapp_number', '2348000000000')) }}?text={{ urlencode('Hello Victor, I am interested in arranging an inspection') }}" target="_blank" rel="noopener noreferrer" class="px-8 py-4 rounded-xl bg-terracotta hover:bg-terracotta-dark text-white font-bold text-center text-base shadow-xl shadow-espresso-dark/50 transition-all">
                        Chat on WhatsApp
                    </a>
                    <a href="tel:{{ preg_replace('/[^\+0-9]/', '', settings('phone', '+234 800 000 0000')) }}" class="px-8 py-4 rounded-xl bg-ivory hover:bg-sand text-espresso-dark font-bold text-center text-base transition-all">
                        Direct Phone Call
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
