<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Catalog Grid — Houseland</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f2ee] text-[#171717] antialiased">

    @php
        $isAdmin = auth()->check() && (auth()->user()->is_admin || auth()->user()->role === 'admin');

        $resolveMedia = function (mixed $path, string $fallback = 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80'): string {
            if (! is_string($path) || trim($path) === '') {
                return $fallback;
            }

            $clean = ltrim(trim($path), '/');

            if (\Illuminate\Support\Str::startsWith($clean, ['http://', 'https://'])) {
                return $clean;
            }

            if (\Illuminate\Support\Str::startsWith($clean, 'storage/')) {
                return '/' . $clean;
            }

            if (\Illuminate\Support\Str::startsWith($clean, 'public/')) {
                $clean = substr($clean, 7);
            }

            return \Illuminate\Support\Facades\Storage::url($clean);
        };

        $activeCategory = request('category', '');
        $activeLocation = request('location', '');
        $activePrice = request('price', '');
        $activeBedrooms = request('bedrooms', '');
    @endphp

    {{-- Top Bar --}}
    <header class="site-wrap pt-5 pb-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight text-[#171717]">
                Houseland
            </a>

            <nav class="flex flex-wrap items-center gap-2 rounded-full bg-white/85 px-3 py-1.5 text-sm font-medium text-[#171717]/80 ring-1 ring-black/10 md:gap-5 md:px-5">
                <a href="{{ route('home') }}" class="rounded-full px-3 py-1 transition hover:text-[#171717]">Home</a>
                <a href="{{ route('properties.index') }}" class="rounded-full bg-[#171717] px-3.5 py-1 text-white">Listings</a>
                <a href="{{ route('properties.feed') }}" class="rounded-full px-3 py-1 transition hover:text-[#171717]">Feed</a>
                @if ($isAdmin)
                    <a href="{{ route('properties.create') }}" class="rounded-full px-3 py-1 transition hover:text-[#171717]">Add Property</a>
                @endif
            </nav>

            <a href="{{ route('home') }}#tour-form"
               class="rounded-full bg-[#98a227] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#848d20]">
                Contact us
            </a>
        </div>
    </header>

    <main class="site-wrap pb-20 pt-3">
        {{-- Header & Filters --}}
        <section class="rounded-3xl border border-black/10 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#98a227]">
                        Property Directory
                    </p>
                    <h1 class="mt-1 text-3xl font-semibold tracking-tight text-[#171717] sm:text-4xl">
                        All Properties
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm text-[#5c5955]">
                        Compare floor counts, square footage, pricing, and viewing availability across active MySQL listings.
                    </p>
                </div>

                @if ($isAdmin)
                    <a href="{{ route('properties.create') }}"
                       class="inline-flex w-fit items-center gap-2 rounded-full bg-[#171717] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#98a227]">
                        + Add Property
                    </a>
                @endif
            </div>

            <form method="GET" action="{{ route('properties.index') }}"
                  class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr_auto]">
                <input type="text"
                       name="location"
                       value="{{ $activeLocation }}"
                       placeholder="Search city, estate, or district..."
                       class="rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm text-[#171717] outline-none ring-1 ring-transparent focus:ring-[#171717]/30">

                <select name="category"
                        class="rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm text-[#171717] outline-none ring-1 ring-transparent focus:ring-[#171717]/30">
                    <option value="">All Categories</option>
                    @foreach (($categories ?? collect()) as $cat)
                        <option value="{{ $cat }}" @selected($activeCategory === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>

                <select name="bedrooms"
                        class="rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm text-[#171717] outline-none ring-1 ring-transparent focus:ring-[#171717]/30">
                    <option value="">Any Bedrooms</option>
                    @foreach ([1, 2, 3, 4, 5] as $bed)
                        <option value="{{ $bed }}" @selected((string) $activeBedrooms === (string) $bed)>{{ $bed }}+ Bedrooms</option>
                    @endforeach
                </select>

                <select name="price"
                        class="rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm text-[#171717] outline-none ring-1 ring-transparent focus:ring-[#171717]/30">
                    <option value="">Any Budget</option>
                    <option value="under-500k" @selected($activePrice === 'under-500k')>Under $500k</option>
                    <option value="500k-1m" @selected($activePrice === '500k-1m')>$500k – $1M</option>
                    <option value="1m-plus" @selected($activePrice === '1m-plus')>$1M+</option>
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="h-[42px] rounded-xl bg-[#171717] px-5 text-sm font-medium text-white transition hover:bg-[#2e2e2e]">
                        Filter
                    </button>
                    @if ($activeCategory || $activeLocation || $activePrice || $activeBedrooms)
                        <a href="{{ route('properties.index') }}"
                           class="inline-flex h-[42px] items-center rounded-xl border border-black/15 bg-white px-3.5 text-xs font-medium text-[#171717] transition hover:bg-[#f4f2ee]">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </section>

        @if (session('success'))
            <div class="mt-5 rounded-2xl border border-[#98a227]/35 bg-[#98a227]/12 px-4 py-3 text-sm font-medium text-[#171717]">
                {{ session('success') }}
            </div>
        @endif

        {{-- Aligned Catalog Grid --}}
        <section class="mt-8">
            <div class="listings-grid items-stretch">
                @forelse ($properties as $property)
                    @php
                        $imageSrc = $resolveMedia(
                            $property->hero_image ?? $property->image_path ?? null
                        );
                        $hasVideo = ! empty($property->hero_video ?? ($property->video_path ?? null));
                        $routeKey = $property->slug ?? $property->id;
                    @endphp

                    <article class="listing-card group flex h-full flex-col overflow-hidden rounded-3xl border border-black/10 bg-white shadow-sm transition hover:border-black/25">
                        <a href="{{ route('properties.show', $routeKey) }}"
                           class="relative block aspect-[4/3] w-full shrink-0 overflow-hidden bg-[#eae7e1]">
                            <img src="{{ $imageSrc }}"
                                 alt="{{ $property->title }}"
                                 loading="lazy"
                                 class="h-full w-full object-cover">
                            <span class="absolute left-3 top-3 rounded-full bg-white/95 px-3 py-1 text-[11px] font-semibold text-[#171717]">
                                {{ $property->category ?: 'Residence' }}
                            </span>
                            @if ($hasVideo)
                                <span class="absolute right-3 top-3 rounded-full bg-[#171717]/90 px-3 py-1 text-[11px] font-semibold text-white">
                                    Video Tour
                                </span>
                            @endif
                        </a>

                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 text-xs text-[#5c5955]">
                                    <span>{{ (int) ($property->bedrooms ?? 0) }} Beds</span>
                                    <span>&middot;</span>
                                    <span>{{ (int) ($property->bathrooms ?? 0) }} Baths</span>
                                    <span>&middot;</span>
                                    <span>{{ number_format((int) ($property->sqft ?? 0)) }} sqft</span>
                                </div>

                                <h2 class="mt-2 line-clamp-1 text-lg font-semibold tracking-tight text-[#171717]">
                                    <a href="{{ route('properties.show', $routeKey) }}" class="group-hover:underline">
                                        {{ $property->title }}
                                    </a>
                                </h2>

                                <p class="mt-1 line-clamp-1 text-xs text-[#5c5955]">
                                    {{ $property->location }}
                                </p>
                            </div>

                            <div class="mt-5 flex items-center justify-between gap-3 border-t border-black/10 pt-4">
                                <span class="text-base font-semibold text-[#171717]">
                                    ${{ number_format((float) ($property->price ?? 0), 0) }}
                                </span>

                                <div class="flex items-center gap-2">
                                    @if ($isAdmin)
                                        <a href="{{ route('properties.edit', $routeKey) }}"
                                           class="rounded-full border border-black/15 px-3 py-1.5 text-xs font-medium text-[#171717] transition hover:bg-[#f4f2ee]">
                                            Edit
                                        </a>
                                    @endif
                                    <a href="{{ route('properties.show', $routeKey) }}"
                                       class="rounded-full bg-[#171717] px-3.5 py-1.5 text-xs font-medium text-white transition hover:bg-[#98a227]">
                                        View
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl border border-dashed border-black/20 bg-white p-12 text-center">
                        <h2 class="text-lg font-semibold text-[#171717]">No properties match your filters</h2>
                        <p class="mt-1 text-sm text-[#5c5955]">Try clearing one of the filters or add a new property.</p>
                        <div class="mt-5 flex flex-wrap justify-center gap-3">
                            <a href="{{ route('properties.index') }}"
                               class="rounded-full border border-black/15 px-5 py-2.5 text-xs font-medium text-[#171717]">
                                Reset Filters
                            </a>
                            @if ($isAdmin)
                                <a href="{{ route('properties.create') }}"
                                   class="rounded-full bg-[#98a227] px-5 py-2.5 text-xs font-semibold text-white">
                                    + Add Property
                                </a>
                            @endif
                        </div>
                    </div>
                @endforelse
            </div>

            @if (method_exists($properties, 'links'))
                <div class="mt-8">
                    {{ $properties->links() }}
                </div>
            @endif
        </section>
    </main>

    <footer class="w-full bg-[#0d0d0d] text-white">
        <div class="site-wrap flex flex-col items-start justify-between gap-4 py-8 text-xs text-white/65 sm:flex-row sm:items-center">
            <a href="{{ route('home') }}" class="text-base font-semibold tracking-tight text-white">Houseland</a>
            <div class="flex flex-wrap items-center gap-5">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <a href="{{ route('properties.feed') }}" class="hover:text-white">Feed</a>
                <span>&copy; {{ date('Y') }} Houseland</span>
            </div>
        </div>
    </footer>
</body>
</html>
