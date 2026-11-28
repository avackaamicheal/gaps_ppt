@extends('layouts.public')

@section('title', 'Verified Land & Properties For Sale — ' . settings('agency_name', 'Gaps Homes Nig Ltd'))

@section('content')
<!-- Header Hero Banner (Architectural Backdrop + Terracotta & Espresso Scrim) -->
<section class="relative bg-espresso-dark text-white overflow-hidden py-16 lg:py-20 border-b border-espresso">
    <!-- Full-bleed architectural twilight backdrop -->
    <img src="{{ asset('images/hero-property.jpg') }}"
         alt="Luxury residential property at twilight"
         class="absolute inset-0 w-full h-full object-cover object-center">

    <!-- Directional Espresso-to-Terracotta scrim for text contrast & palette harmony -->
    <div class="absolute inset-0 bg-gradient-to-r from-espresso-dark/95 via-espresso/80 to-terracotta-dark/50"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-espresso-dark/75 via-transparent to-espresso-dark/30"></div>
    <div class="absolute -top-32 -right-32 w-96 h-96 bg-terracotta/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-terracotta/20 border border-terracotta/40 text-sand text-xs font-semibold uppercase tracking-wider mb-4">
                <span class="text-terracotta tracking-tighter">★★★★★</span>
                <span>Verified Nigerian Listings</span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                Available <span class="text-terracotta">Property Inventory</span>
            </h1>

            <p class="text-sm sm:text-base text-sand/85 mt-3 leading-relaxed max-w-2xl">
                Discover pre-screened land plots, modern residential developments, and commercial properties with verified title documentation across Nigeria.
            </p>
        </div>
    </div>
</section>

<!-- Filter Section -->
<section class="bg-white/95 backdrop-blur-xs border-b border-sand py-6 sticky top-20 z-20 shadow-xs"
         x-data="{
             locationConfig: {{ Js::from($locationConfig) }},
             selectedState: '{{ request('state', '') }}',
             selectedLga: '{{ request('lga', '') }}',
             get lgas() {
                 return (this.selectedState && this.locationConfig.states && this.locationConfig.states[this.selectedState])
                     ? Object.keys(this.locationConfig.states[this.selectedState])
                     : [];
             }
         }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('properties.index') }}" class="space-y-4">

            <!-- Category Filter Tabs -->
            <div class="flex flex-wrap items-center gap-2 pb-2 border-b border-sand/50">
                <a href="{{ route('properties.index', request()->except('category', 'page')) }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ !request()->filled('category') ? 'bg-terracotta text-white shadow-sm' : 'bg-ivory text-espresso hover:bg-sand/60' }}">
                    All Properties
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('properties.index', array_merge(request()->except('category', 'page'), ['category' => $cat->slug])) }}"
                       class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ request('category') === $cat->slug ? 'bg-terracotta text-white shadow-sm' : 'bg-ivory text-espresso hover:bg-sand/60' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <!-- Detailed Search Controls -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                @if (request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                <!-- Keyword -->
                <div>
                    <input type="text" name="keyword" value="{{ request('keyword') }}"
                           placeholder="Search title, neighbourhood, reference..."
                           class="w-full px-3.5 py-2.5 rounded-xl bg-ivory/70 border border-sand text-xs text-espresso-dark placeholder-espresso/45 focus:outline-hidden focus:ring-2 focus:ring-terracotta focus:border-terracotta focus:bg-white">
                </div>

                <!-- State -->
                <div>
                    <select name="state" x-model="selectedState"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-ivory/70 border border-sand text-xs text-espresso-dark focus:outline-hidden focus:ring-2 focus:ring-terracotta focus:border-terracotta focus:bg-white">
                        <option value="">All States</option>
                        @foreach (array_keys(config('nigerian_locations.states', [])) as $st)
                            <option value="{{ $st }}" {{ request('state') === $st ? 'selected' : '' }}>
                                {{ $st }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- LGA -->
                <div>
                    <select name="lga" x-model="selectedLga"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-ivory/70 border border-sand text-xs text-espresso-dark focus:outline-hidden focus:ring-2 focus:ring-terracotta focus:border-terracotta focus:bg-white">
                        <option value="">All LGAs</option>
                        <template x-for="lga in lgas" :key="lga">
                            <option :value="lga" x-text="lga" :selected="lga === '{{ request('lga') }}'"></option>
                        </template>
                    </select>
                </div>

                <!-- Max Price -->
                <div>
                    <select name="max_price"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-ivory/70 border border-sand text-xs text-espresso-dark focus:outline-hidden focus:ring-2 focus:ring-terracotta focus:border-terracotta focus:bg-white">
                        <option value="">Max Budget (Any)</option>
                        <option value="25000000" {{ request('max_price') == '25000000' ? 'selected' : '' }}>Up to ₦25 Million</option>
                        <option value="50000000" {{ request('max_price') == '50000000' ? 'selected' : '' }}>Up to ₦50 Million</option>
                        <option value="100000000" {{ request('max_price') == '100000000' ? 'selected' : '' }}>Up to ₦100 Million</option>
                        <option value="250000000" {{ request('max_price') == '250000000' ? 'selected' : '' }}>Up to ₦250 Million</option>
                        <option value="500000000" {{ request('max_price') == '500000000' ? 'selected' : '' }}>Up to ₦500 Million</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-terracotta hover:bg-terracotta-dark text-white font-bold text-xs shadow-sm transition-all cursor-pointer">
                        Filter Results
                    </button>
                    @if (request()->hasAny(['keyword', 'state', 'lga', 'category', 'max_price', 'min_price']))
                        <a href="{{ route('properties.index') }}" class="py-2.5 px-3 rounded-xl bg-ivory hover:bg-sand/70 text-espresso text-xs font-semibold transition-colors border border-sand/60">
                            Reset
                        </a>
                    @endif
                </div>
            </div>

        </form>
    </div>
</section>

<!-- Properties Grid (60% Dominant Ivory Canvas) -->
<section class="py-12 bg-ivory">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-center justify-between mb-8">
            <p class="text-xs font-semibold text-espresso/70 uppercase tracking-wider">
                Showing {{ $properties->total() }} Available {{ Str::plural('Property', $properties->total()) }}
            </p>
        </div>

        @if ($properties->isEmpty())
            <div class="py-16 text-center bg-white rounded-3xl border border-sand/80 p-8 shadow-xs">
                <div class="w-14 h-14 rounded-2xl bg-ivory flex items-center justify-center text-terracotta mx-auto mb-4 border border-sand/60">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-espresso-dark">No Properties Found</h3>
                <p class="text-xs text-espresso/65 mt-1.5 max-w-sm mx-auto">
                    We could not find published listings matching your specified filters. Try selecting a different state or reset your filters.
                </p>
                <div class="mt-5">
                    <a href="{{ route('properties.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-terracotta hover:bg-terracotta-dark text-white font-semibold text-xs shadow-sm transition-colors">
                        View All Available Properties
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($properties as $property)
                    <article class="bg-white rounded-2xl border border-sand/80 hover:border-terracotta/60 overflow-hidden shadow-xs hover:shadow-xl transition-all flex flex-col group">

                        <!-- Thumbnail & Cover -->
                        <a href="{{ route('properties.show', $property->slug) }}" class="relative block h-56 bg-espresso-dark overflow-hidden">
                            @if ($property->cover_url)
                                <img src="{{ $property->cover_url }}" alt="{{ $property->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-tr from-espresso-dark to-espresso text-sand/50">
                                    <svg class="w-10 h-10 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif

                            <!-- Top Badges -->
                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                                <span class="px-2.5 py-1 rounded-md text-2xs font-extrabold uppercase tracking-wider text-white shadow-sm {{ $property->isLand() ? 'bg-espresso' : 'bg-terracotta-dark' }}">
                                    {{ $property->category->name }}
                                </span>
                                @if ($property->is_featured)
                                    <span class="px-2 py-1 rounded-md text-2xs font-extrabold bg-terracotta text-white shadow-sm">
                                        ★ Featured
                                    </span>
                                @endif
                            </div>

                            <span class="absolute bottom-3 right-3 px-2 py-0.5 rounded text-3xs font-mono font-bold bg-espresso-dark/85 text-ivory">
                                {{ $property->reference }}
                            </span>
                        </a>

                        <!-- Card Body -->
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-1.5 text-xs text-espresso/65 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-terracotta shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                    </svg>
                                    <span class="truncate">{{ $property->neighbourhood }}, {{ $property->state }}</span>
                                </div>

                                <h2 class="text-base font-bold text-espresso-dark group-hover:text-terracotta-dark transition-colors line-clamp-2">
                                    <a href="{{ route('properties.show', $property->slug) }}">
                                        {{ $property->title }}
                                    </a>
                                </h2>

                                <p class="text-xs text-espresso/70 mt-2 line-clamp-2">
                                    {{ $property->description }}
                                </p>
                            </div>

                            <!-- Specific Attributes Snippet -->
                            <div class="mt-4 pt-4 border-t border-sand/50">
                                @if ($property->isLand())
                                    <div class="flex items-center justify-between text-2xs text-espresso/75">
                                        <span>Size: <strong class="text-espresso-dark">{{ $property->plot_size ?: ($property->number_of_plots ? $property->number_of_plots . ' Plots' : 'Verified Plot') }}</strong></span>
                                        <span class="truncate max-w-[140px] text-terracotta-dark font-semibold">{{ $property->title_type ?: 'Surveyed' }}</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-4 text-2xs text-espresso/75">
                                        @if ($property->bedrooms)
                                            <span class="flex items-center gap-1">
                                                <strong class="text-espresso-dark">{{ $property->bedrooms }}</strong> Beds
                                            </span>
                                        @endif
                                        @if ($property->bathrooms)
                                            <span class="flex items-center gap-1">
                                                <strong class="text-espresso-dark">{{ $property->bathrooms }}</strong> Baths
                                            </span>
                                        @endif
                                        @if ($property->building_condition)
                                            <span class="text-espresso/60 truncate ml-auto">
                                                {{ $property->building_condition }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <div class="mt-4 flex items-center justify-between">
                                    <div>
                                        <span class="block text-3xs uppercase font-semibold text-espresso/50">Asking Price</span>
                                        <span class="text-lg font-black text-espresso-dark font-mono tracking-tight">
                                            {{ $property->formatted_price }}
                                        </span>
                                    </div>

                                    <a href="{{ route('properties.show', $property->slug) }}"
                                       class="px-3.5 py-2 rounded-xl bg-espresso group-hover:bg-terracotta text-white text-xs font-bold transition-colors">
                                        View Details &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>

                    </article>
                @endforeach
            </div>

            <!-- Pagination -->
            @if ($properties->hasPages())
                <div class="mt-12">
                    {{ $properties->links() }}
                </div>
            @endif
        @endif

    </div>
</section>
@endsection
