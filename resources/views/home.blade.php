<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Houseland — Homes, Plots &amp; Residential Listings</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f2ee] text-[#171717] antialiased">

    @php
        $resolveMedia = function (mixed $path, string $fallback = ''): string {
            if (! is_string($path) || trim($path) === '') {
                return $fallback;
            }

            return \Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])
                ? $path
                : \Illuminate\Support\Facades\Storage::url($path);
        };

        $allProperties = collect($properties ?? []);
        $featuredResidences = $allProperties->take(3);
        $exploreListings = $allProperties->take(6);
    @endphp

    {{-- Full-bleed Hero with Overlay Navbar + Overlapping Filter Bar --}}
    <section class="relative w-full">
        <div class="relative min-h-[580px] w-full overflow-hidden bg-[#1c1d1a] lg:min-h-[660px]">
            <img src="{{ $resolveMedia($heroImage ?? null, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1800&q=80') }}"
                 alt="Modern two-story residence"
                 class="absolute inset-0 h-full w-full object-cover object-center">
            <div class="hero-scrim absolute inset-0"></div>

            <div class="site-wrap relative z-10 flex h-full min-h-[580px] flex-col justify-between py-6 lg:min-h-[660px] lg:py-7">
                {{-- Overlay Navbar --}}
                <header class="flex flex-wrap items-center justify-between gap-4">
                    <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight text-white">
                        Houseland
                    </a>

<nav class="flex flex-wrap items-center gap-1 rounded-full bg-white/20 px-2 py-1 text-xs font-medium text-white/90 backdrop-blur-md ring-1 ring-white/25 sm:gap-2 sm:text-sm">
    <a href="{{ route('home') }}" class="rounded-full bg-white px-4 py-1.5 text-[#171717]">Home</a>
    <a href="#featured" class="rounded-full px-3.5 py-1.5 transition hover:bg-white/15 hover:text-white">Projects</a>
    <a href="{{ route('properties.feed') }}" class="rounded-full px-3.5 py-1.5 transition hover:bg-white/15 hover:text-white">Feed</a>
    <a href="#help" class="rounded-full px-3.5 py-1.5 transition hover:bg-white/15 hover:text-white">Services</a>
    <a href="{{ route('properties.index') }}" class="rounded-full px-3.5 py-1.5 transition hover:bg-white/15 hover:text-white">Listings</a>
</nav>


                    <a href="#tour-form"
                       class="rounded-full bg-[#98a227] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#848d20]">
                        Contact us
                    </a>
                </header>

                {{-- Hero Copy --}}
                <div class="max-w-xl pb-16 pt-12 lg:pb-20">
                    <h1 class="text-4xl font-semibold leading-[1.06] tracking-tight text-white sm:text-5xl lg:text-[3.5rem]">
                        Find Your Dream<br>Living Room
                    </h1>
                    <p class="mt-4 max-w-md text-sm leading-relaxed text-white/85 sm:text-base">
                        Explore premium apartments, plots, and commercial spaces tailored to your lifestyle.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach (['House', 'Apartment', 'Residential'] as $quickType)
                            <a href="{{ route('home', ['type' => $quickType]) }}#listings"
                               class="rounded-full bg-white/95 px-4 py-1.5 text-xs font-medium text-[#171717] transition hover:bg-white">
                                {{ $quickType }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="site-wrap">
            <form method="GET" action="{{ route('home') }}#listings"
                  id="tour-form"
                  class="relative z-20 mx-auto -mt-12 w-full max-w-5xl rounded-2xl border border-black/10 bg-white p-4 shadow-[0_18px_40px_-20px_rgba(23,23,23,0.28)] sm:p-5">
                <p class="mb-3 text-sm font-semibold text-[#171717]">Find your perfect home</p>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_1fr_auto] lg:items-end">
                    <div>
                        <label for="type" class="mb-1 block text-xs font-medium text-[#5c5955]">Type</label>
                        <input id="type" name="type" type="text" value="{{ request('type') }}"
                               placeholder="Enter type"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm text-[#171717] outline-none ring-1 ring-transparent focus:ring-[#171717]/30">
                    </div>

                    <div>
                        <label for="price" class="mb-1 block text-xs font-medium text-[#5c5955]">Price</label>
                        <select id="price" name="price"
                                class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm text-[#171717] outline-none ring-1 ring-transparent focus:ring-[#171717]/30">
                            <option value="">Any budget</option>
                            <option value="under-500k" @selected(request('price') === 'under-500k')>Under $500k</option>
                            <option value="500k-1m" @selected(request('price') === '500k-1m')>$500k – $1M</option>
                            <option value="1m-plus" @selected(request('price') === '1m-plus')>$1M+</option>
                        </select>
                    </div>

                    <div>
                        <label for="location" class="mb-1 block text-xs font-medium text-[#5c5955]">Locations</label>
                        <input id="location" name="location" type="text" value="{{ request('location') }}"
                               placeholder="City or district"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm text-[#171717] outline-none ring-1 ring-transparent focus:ring-[#171717]/30">
                    </div>

                    <div>
                        <label for="bedrooms" class="mb-1 block text-xs font-medium text-[#5c5955]">Number of rooms</label>
                        <select id="bedrooms" name="bedrooms"
                                class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm text-[#171717] outline-none ring-1 ring-transparent focus:ring-[#171717]/30">
                            <option value="">Any rooms</option>
                            <option value="2" @selected(request('bedrooms') === '2')>2+ Bedrooms</option>
                            <option value="3" @selected(request('bedrooms') === '3')>3+ Bedrooms</option>
                            <option value="4" @selected(request('bedrooms') === '4')>4+ Bedrooms</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="h-[42px] rounded-xl bg-[#171717] px-5 text-sm font-medium text-white transition hover:bg-[#2e2e2e]">
                        Search Properties
                    </button>
                </div>
            </form>
        </div>
    </section>

    <main class="site-wrap space-y-20 pb-20 pt-16">

        {{-- Best Residence From Us For You --}}
        <section id="featured" class="pt-2">
            <div class="mb-7 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <h2 class="text-3xl font-semibold leading-tight tracking-tight text-[#171717] sm:text-4xl">
                    Best Residence From<br>Us For You
                </h2>
                <p class="max-w-sm text-sm leading-relaxed text-[#5c5955]">
                    Curated residences selected for architectural finish, clear documentation, and long-term neighborhood value.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @forelse ($featuredResidences as $property)
                    @php
                        $imageSrc = $resolveMedia(
                            $property->hero_image,
                            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80'
                        );
                    @endphp
                    <article class="listing-card group">
                        <a href="{{ route('properties.show', $property->slug ?? $property->id) }}" class="block">
                            <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-stone-200">
                                <img src="{{ $imageSrc }}"
                                     alt="{{ $property->title }}"
                                     class="h-full w-full object-cover">
                                <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-[11px] font-medium text-[#171717]">
                                    For Sale
                                </span>
                            </div>
                            <div class="mt-3.5 flex items-center justify-between gap-2">
                                <h3 class="truncate text-base font-semibold text-[#171717] group-hover:underline">
                                    {{ $property->title }}
                                </h3>
                                <span class="shrink-0 rounded-full border border-black/15 bg-white px-2.5 py-0.5 text-[11px] font-medium text-[#171717]">
                                    {{ $property->category }}
                                </span>
                            </div>
                            <div class="mt-1 flex items-center justify-between gap-2 text-xs text-[#5c5955]">
                                <span class="font-semibold text-[#171717]">${{ number_format((float) $property->price, 2) }}</span>
                                <span class="truncate">{{ $property->location }}</span>
                            </div>
                        </a>
                    </article>
                @empty
                    @foreach ([
                        ['title' => 'Skyline Villa', 'category' => 'House', 'price' => '$1,250,000.00', 'location' => 'Lekki Phase 1, Lagos', 'img' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80'],
                        ['title' => 'Cedar Court Loft', 'category' => 'Apartment', 'price' => '$640,000.00', 'location' => 'Victoria Island, Lagos', 'img' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80'],
                        ['title' => 'Obsidian Ridge', 'category' => 'Residential', 'price' => '$980,000.00', 'location' => 'Ikeja GRA, Lagos', 'img' => 'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?auto=format&fit=crop&w=1200&q=80'],
                    ] as $fallbackCard)
                        <article class="listing-card">
                            <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-stone-200">
                                <img src="{{ $fallbackCard['img'] }}" alt="{{ $fallbackCard['title'] }}" class="h-full w-full object-cover">
                                <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-[11px] font-medium text-[#171717]">For Sale</span>
                            </div>
                            <div class="mt-3.5 flex items-center justify-between gap-2">
                                <h3 class="text-base font-semibold text-[#171717]">{{ $fallbackCard['title'] }}</h3>
                                <span class="rounded-full border border-black/15 bg-white px-2.5 py-0.5 text-[11px] font-medium text-[#171717]">{{ $fallbackCard['category'] }}</span>
                            </div>
                            <div class="mt-1 flex items-center justify-between gap-2 text-xs text-[#5c5955]">
                                <span class="font-semibold text-[#171717]">{{ $fallbackCard['price'] }}</span>
                                <span>{{ $fallbackCard['location'] }}</span>
                            </div>
                        </article>
                    @endforeach
                @endforelse
            </div>

            {{-- Stats Strip --}}
            <div class="mt-10 grid grid-cols-2 gap-6 border-y border-black/10 py-7 sm:grid-cols-4">
                <div>
                    <p class="text-xs text-[#5c5955]">Total Homes</p>
                    <p class="mt-1 text-2xl font-semibold tracking-tight text-[#171717] sm:text-3xl">6,675+</p>
                </div>
                <div>
                    <p class="text-xs text-[#5c5955]">Cities</p>
                    <p class="mt-1 text-2xl font-semibold tracking-tight text-[#171717] sm:text-3xl">25+</p>
                </div>
                <div>
                    <p class="text-xs text-[#5c5955]">Key Handovers</p>
                    <p class="mt-1 text-2xl font-semibold tracking-tight text-[#171717] sm:text-3xl">2,050+</p>
                </div>
                <div>
                    <p class="text-xs text-[#5c5955]">Advisors</p>
                    <p class="mt-1 text-2xl font-semibold tracking-tight text-[#171717] sm:text-3xl">300+</p>
                </div>
            </div>
        </section>

        {{-- Discover Properties with the Best Value --}}
        <section id="value" class="text-center">
            <h2 class="text-3xl font-semibold leading-tight tracking-tight text-[#171717] sm:text-4xl">
                Discover Properties with<br>the Best Value
            </h2>
            <p class="mx-auto mt-3 max-w-lg text-sm leading-relaxed text-[#5c5955]">
                Compare price-per-square-foot, transit access, and active residential zones across the map.
            </p>
            <div class="mt-5">
                <a href="{{ route('properties.index') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-[#171717] px-5 py-2.5 text-xs font-medium text-white transition hover:bg-[#2e2e2e]">
                    See More Properties &rarr;
                </a>
            </div>

            <div class="relative mt-8 overflow-hidden rounded-2xl border border-black/10 bg-[#e6e4df]">
                <img src="https://images.unsplash.com/photo-1524661135-423995f22d0b?auto=format&fit=crop&w=1600&q=80"
                     alt="Neighborhood property map overview"
                     class="h-[230px] w-full object-cover opacity-80 sm:h-[290px]">
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#171717]/35 via-transparent to-transparent"></div>
                <span class="absolute left-5 top-5 rounded-full bg-white px-3.5 py-1.5 text-xs font-semibold text-[#171717] shadow-sm">
                    Lekki &middot; Victoria Island &middot; Ikoyi
                </span>
            </div>
        </section>

        {{-- How We Can Help You --}}
        <section id="help" class="pt-2">
            <h2 class="mb-8 text-center text-3xl font-semibold tracking-tight text-[#171717] sm:text-4xl">
                How We Can Help You
            </h2>

            <div class="help-grid">
                <div class="overflow-hidden rounded-2xl bg-white">
                    <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994?auto=format&fit=crop&w=1200&q=80"
                         alt="Brick residential home exterior"
                         class="aspect-[4/3] w-full object-cover">
                </div>

                <div class="divide-y divide-black/10 border-y border-black/10">
                    @php
                        $guides = [
                            ['title' => 'Find Out How Much You Can Afford', 'copy' => 'Check realistic purchase budgets against taxes, closing fees, and reserves.'],
                            ['title' => 'Understand Your Monthly Costs', 'copy' => 'Compare mortgage estimates, HOA dues, insurance, and utility bills upfront.'],
                            ['title' => 'Get Help With Your Down Payment', 'copy' => 'Review deposit schedules, payment milestones, and local buyer programs.'],
                        ];
                    @endphp

                    @foreach ($guides as $guide)
                        <a href="#listings" class="group flex items-center justify-between gap-4 px-2 py-5 transition hover:bg-black/[0.02]">
                            <div class="flex items-start gap-4">
                                <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#171717] text-xs font-semibold text-white">
                                    0{{ $loop->iteration }}
                                </span>
                                <div>
                                    <h3 class="text-base font-semibold text-[#171717]">{{ $guide['title'] }}</h3>
                                    <p class="mt-1 text-sm text-[#5c5955]">{{ $guide['copy'] }}</p>
                                </div>
                            </div>
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-black/15 text-sm text-[#171717] transition group-hover:border-[#171717] group-hover:bg-[#171717] group-hover:text-white">
                                &rarr;
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Explore Premium Living Spaces --}}
        <section id="listings">
            <div class="mb-7 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-3xl font-semibold tracking-tight text-[#171717]">Explore Premium Living Spaces</h2>
                    <p class="mt-1.5 max-w-xl text-sm text-[#5c5955]">
                        Direct MySQL listings with verified floor counts, room dimensions, and viewing availability.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('properties.feed') }}"
                       class="inline-flex w-fit items-center gap-2 rounded-full border border-black/15 bg-white px-4 py-2 text-xs font-medium text-[#171717] transition hover:bg-[#eae7e1]">
                        Live Feed
                    </a>
                    <a href="{{ route('properties.index') }}"
                       class="inline-flex w-fit items-center gap-2 rounded-full bg-[#171717] px-4 py-2 text-xs font-medium text-white transition hover:bg-[#2e2e2e]">
                        See All Properties &rarr;
                    </a>
                </div>
            </div>

            <div class="listings-grid">
                @forelse ($exploreListings as $property)
                    @php
                        $imageSrc = $resolveMedia(
                            $property->hero_image,
                            'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80'
                        );
                        $hasVideo = !empty($property->hero_video ?? ($property->video_path ?? null));
                    @endphp
                    <article class="listing-card group">
                        <a href="{{ route('properties.show', $property->slug ?? $property->id) }}" class="block">
                            <div class="relative aspect-[4/3] overflow-hidden rounded-2xl bg-stone-200">
                                <img src="{{ $imageSrc }}"
                                     alt="{{ $property->title }}"
                                     class="h-full w-full object-cover">
                                <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-[11px] font-medium text-[#171717]">
                                    {{ $property->category }}
                                </span>
                                @if ($hasVideo)
                                    <span class="absolute right-3 top-3 rounded-full bg-[#171717]/88 px-3 py-1 text-[11px] font-semibold text-white">
                                        Video Tour
                                    </span>
                                @endif
                            </div>

                            <div class="pt-3.5">
                                <div class="flex flex-wrap items-center gap-3 text-xs text-[#5c5955]">
                                    <span>{{ $property->bedrooms }} Bedrooms</span>
                                    <span>&middot;</span>
                                    <span>{{ $property->bathrooms }} Bathrooms</span>
                                    <span>&middot;</span>
                                    <span>{{ number_format((int) $property->sqft) }} sqft</span>
                                </div>

                                <h3 class="mt-1.5 text-base font-semibold text-[#171717] group-hover:underline">
                                    {{ $property->title }}
                                </h3>

                                <div class="mt-1 flex items-center justify-between gap-2 text-sm">
                                    <span class="font-semibold text-[#171717]">${{ number_format((float) $property->price, 2) }}</span>
                                    <span class="truncate text-xs text-[#5c5955]">{{ $property->location }}</span>
                                </div>
                            </div>
                        </a>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-black/20 bg-white p-10 text-center">
                        <p class="text-base font-medium text-[#171717]">No properties in MySQL yet</p>
                        <p class="mt-1 text-sm text-[#5c5955]">
                            Add a listing on <a href="{{ route('properties.create') }}" class="font-medium underline">Add Property</a> or run your seeder to populate this grid.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- What Our Client Say? --}}
        <section id="reviews" x-data="reviewCarousel()">
            <h2 class="mb-7 text-center text-3xl font-semibold tracking-tight text-[#171717]">
                What Our Client Say?
            </h2>

            @php
                $reviews = [
                    [
                        'name' => 'John Adeyemi',
                        'role' => 'Enterprise District Manager',
                        'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=160&q=80',
                        'quote' => 'We had the pleasure of working with the Houseland team and it was fantastic. Clear pricing sheets and fast viewing slots.',
                    ],
                    [
                        'name' => 'Sarah Lin',
                        'role' => 'Enterprise District Manager',
                        'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=160&q=80',
                        'quote' => 'Every inspection note and service charge breakdown was sent upfront before we signed anything.',
                    ],
                    [
                        'name' => 'Marcus Thorne',
                        'role' => 'Enterprise District Manager',
                        'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=160&q=80',
                        'quote' => 'Straightforward comps and zero fluff. Easy to compare yields across three neighborhoods.',
                    ],
                    [
                        'name' => 'Amaka Okafor',
                        'role' => 'Portfolio Buyer · Lekki',
                        'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=160&q=80',
                        'quote' => 'Smooth walkthroughs and accurate build milestones from initial inquiry to handover.',
                    ],
                ];
            @endphp

            <div class="reviews-grid">
                @foreach ($reviews as $index => $review)
                    <div
                        x-show="isVisible({{ $index }})"
                        class="flex min-h-[210px] flex-col justify-between rounded-2xl bg-[#e6e4df] p-6 text-[#171717]">
                        <div>
                            <div class="mb-4 text-xs tracking-[0.2em] text-[#171717]">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            <p class="text-sm leading-relaxed text-[#171717]/85">
                                {{ $review['quote'] }}
                            </p>
                        </div>

                        <div class="mt-6 flex items-center gap-3">
                            <img src="{{ $review['avatar'] }}"
                                 alt="{{ $review['name'] }}"
                                 class="h-9 w-9 shrink-0 rounded-full object-cover">
                            <div class="min-w-0">
                                <p class="truncate text-xs font-semibold text-[#171717]">{{ $review['name'] }}</p>
                                <p class="truncate text-[11px] text-[#5c5955]">{{ $review['role'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex items-center justify-center gap-2.5">
                <button type="button"
                        @click="prev()"
                        aria-label="Previous reviews"
                        class="flex h-7 w-7 items-center justify-center rounded-full border border-black/25 text-xs text-[#171717] transition hover:border-[#171717] hover:bg-[#171717] hover:text-white">
                    &larr;
                </button>
                <button type="button"
                        @click="next()"
                        aria-label="Next reviews"
                        class="flex h-7 w-7 items-center justify-center rounded-full border border-black/25 text-xs text-[#171717] transition hover:border-[#171717] hover:bg-[#171717] hover:text-white">
                    &rarr;
                </button>
            </div>
        </section>

    </main>

    {{-- Two-Band Dark Footer --}}
    <footer class="w-full bg-[#0d0d0d] text-white">
        <div class="site-wrap py-12 sm:py-14">
            <div class="flex flex-col gap-6 border-b border-white/15 pb-10 md:flex-row md:items-end md:justify-between">
                <div class="max-w-md">
                    <h2 class="text-2xl font-semibold tracking-tight text-white sm:text-3xl">
                        Ready To Work With Us?
                    </h2>
                    <p class="mt-2 text-xs leading-relaxed text-white/60 sm:text-sm">
                        Real estate decisions move faster with verified listings, clear pricing, and scheduled tours.
                    </p>
                </div>

                <p class="max-w-xs text-xs leading-relaxed text-white/60 md:text-right">
                    Browse current apartments, plots, and residential builds or publish a new listing directly to the stream.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-[1.5fr_1fr_1fr_1fr]">
                <div>
                    <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight text-white">
                        Houseland
                    </a>
                    <p class="mt-3 max-w-xs text-xs leading-relaxed text-white/60">
                        Explore verified apartments, plots, and residential spaces priced for real buyers.
                    </p>

                    <form method="GET" action="{{ route('properties.index') }}"
                          class="mt-5 flex w-full max-w-xs items-center rounded-full border border-white/20 bg-white/5 p-1">
                        <input type="email"
                               name="newsletter_email"
                               placeholder="Enter your email"
                               class="w-full bg-transparent px-3.5 py-1.5 text-xs text-white placeholder-white/45 outline-none">
                        <button type="submit"
                                class="shrink-0 rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-[#171717] transition hover:bg-[#eae7e1]">
                            Subscribe
                        </button>
                    </form>
                </div>

                <div>
                    <h3 class="text-xs font-semibold text-white">Menu</h3>
                    <ul class="mt-4 space-y-2.5 text-xs text-white/60">
                        <li><a href="{{ route('home') }}" class="transition hover:text-white">Home</a></li>
                        <li><a href="{{ route('properties.index') }}" class="transition hover:text-white">Listings</a></li>
                        <li><a href="{{ route('properties.feed') }}" class="transition hover:text-white">Feed</a></li>
                        <li><a href="{{ route('properties.create') }}" class="transition hover:text-white">Add Property</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold text-white">Services</h3>
                    <ul class="mt-4 space-y-2.5 text-xs text-white/60">
                        <li><a href="#help" class="transition hover:text-white">Affordability Guide</a></li>
                        <li><a href="#help" class="transition hover:text-white">Monthly Costs</a></li>
                        <li><a href="#help" class="transition hover:text-white">Down Payment</a></li>
                        <li><a href="#tour-form" class="transition hover:text-white">Book a Tour</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-xs font-semibold text-white">Connect</h3>
                    <ul class="mt-4 space-y-2.5 text-xs text-white/60">
                        <li><a href="#reviews" class="transition hover:text-white">Reviews</a></li>
                        <li><span>Eti-Osa, Lagos</span></li>
                        <li><span>&copy; {{ date('Y') }} Houseland</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function reviewCarousel() {
            const total = 4;
            const visibleCount = 3;
            return {
                start: 0,
                isVisible(index) {
                    for (let offset = 0; offset < visibleCount; offset++) {
                        if ((this.start + offset) % total === index) {
                            return true;
                        }
                    }
                    return false;
                },
                next() {
                    this.start = (this.start + 1) % total;
                },
                prev() {
                    this.start = (this.start - 1 + total) % total;
                },
            };
        }
    </script>
</body>
</html>
