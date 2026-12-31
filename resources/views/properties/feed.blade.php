<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Live Feed — Houseland</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f2ee] text-[#171717] antialiased">

    @php
        $activeMode = request('mode', 'all');
        $activeCategory = request('category', '');
        $activePrice = request('price', '');
        $activeBedrooms = request('bedrooms', '');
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
    @endphp

    {{-- Top Navigation --}}
    <header class="site-wrap pt-5 pb-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight text-[#171717]">
                    Houseland
                </a>
                <span class="inline-flex items-center gap-2 rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-medium text-[#171717]">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-[#98a227]"></span>
                    Live Stream
                </span>
            </div>

            <nav class="flex items-center gap-5 text-sm font-medium text-[#171717]/80">
                <a href="{{ route('home') }}" class="transition hover:text-[#171717]">Home</a>
                <a href="{{ route('properties.index') }}" class="transition hover:text-[#171717]">Catalog Grid</a>
                <a href="{{ route('properties.feed') }}" class="font-semibold text-[#171717] underline decoration-[#98a227] decoration-2 underline-offset-8">Feed</a>
                @if ($isAdmin)
                    <a href="{{ route('properties.create') }}"
                       class="rounded-full bg-[#98a227] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-[#848d20]">
                        + Add Property
                    </a>
                @endif
            </nav>
        </div>
    </header>

    <main class="site-wrap pb-20 pt-3">
        {{-- Stream Header & Filter Bar --}}
        <section class="rounded-3xl border border-black/10 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-[#98a227]">
                        Chronological Discovery
                    </p>
                    <h1 class="mt-1 text-3xl font-semibold tracking-tight text-[#171717] sm:text-4xl">
                        Property Feed
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm text-[#5c5955]">
                        Freshly uploaded listings, milestone construction progress, and recent edits across Lagos—ordered latest first.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @php
                        $modes = [
                            'all'       => 'All Updates',
                            'new'       => 'New Listings',
                            'building'  => 'In Build',
                            'completed' => 'Ready Now',
                        ];
                    @endphp
                    @foreach ($modes as $key => $label)
                        <button type="button"
                                data-mode-btn="{{ $key }}"
                                class="mode-btn rounded-full px-4 py-2 text-xs font-medium transition {{ $activeMode === $key ? 'bg-[#171717] text-white' : 'bg-[#f4f2ee] text-[#171717] hover:bg-[#e8e4dc]' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Search & Facets --}}
            <form method="GET" action="{{ route('properties.feed') }}" class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <input type="hidden" name="mode" id="feed-mode-input" value="{{ $activeMode }}">

                <input type="text"
                       name="location"
                       value="{{ $search ?? '' }}"
                       placeholder="Search Lekki, Ikoyi, VI..."
                       class="rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm text-[#171717] outline-none focus:ring-1 focus:ring-[#171717]/30 lg:col-span-2">

                <select name="category"
                        class="rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm text-[#171717] outline-none focus:ring-1 focus:ring-[#171717]/30">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($activeCategory === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>

                <select name="bedrooms"
                        class="rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm text-[#171717] outline-none focus:ring-1 focus:ring-[#171717]/30">
                    <option value="">Any Beds</option>
                    @foreach ([1, 2, 3, 4, 5] as $bed)
                        <option value="{{ $bed }}" @selected((string) $activeBedrooms === (string) $bed)>{{ $bed }}+ Beds</option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <select name="price"
                            class="w-full rounded-xl bg-[#f4f2ee] px-3 py-2.5 text-sm text-[#171717] outline-none focus:ring-1 focus:ring-[#171717]/30">
                        <option value="">Any Price</option>
                        <option value="under-500k" @selected($activePrice === 'under-500k')>Under 500k</option>
                        <option value="500k-1m" @selected($activePrice === '500k-1m')>500k – 1M</option>
                        <option value="1m-plus" @selected($activePrice === '1m-plus')>1M+</option>
                    </select>
                    <button type="submit"
                            class="shrink-0 rounded-xl bg-[#171717] px-4 py-2.5 text-sm font-medium text-white transition hover:bg-[#98a227]">
                        Filter
                    </button>
                </div>
            </form>

            @if ($activeCategory || $search || $activeBedrooms || $activePrice || $activeMode !== 'all')
                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-[#5c5955]">
                    <span>Active filters:</span>
                    <a href="{{ route('properties.feed') }}"
                       class="rounded-full border border-black/15 px-3 py-1 font-medium text-[#171717] hover:bg-[#f4f2ee]">
                        Clear all
                    </a>
                </div>
            @endif
        </section>

        @if (session('success'))
            <div class="mt-5 rounded-2xl border border-[#98a227]/35 bg-[#98a227]/12 px-4 py-3 text-sm font-medium text-[#171717]">
                {{ session('success') }}
            </div>
        @endif

        {{-- Single Grid Stream --}}
        <div class="mt-8" id="feed-stream">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($properties as $property)
                    @php
                        $progress = (int) ($property->build_progress ?? 0);
                        $isNew = $property->created_at?->gt(now()->subDays(7)) ?? false;
                        $wasUpdated = $property->updated_at && $property->created_at && $property->updated_at->gt($property->created_at->copy()->addMinutes(2));

                        if ($progress >= 100) {
                            $streamBucket = 'completed';
                            $badgeText = 'Ready Now';
                            $badgeClass = 'bg-[#98a227]/15 text-[#5b6212] border-[#98a227]/30';
                        } elseif ($progress > 0) {
                            $streamBucket = 'building';
                            $badgeText = 'Build Update';
                            $badgeClass = 'bg-amber-50 text-amber-900 border-amber-200';
                        } elseif ($wasUpdated) {
                            $streamBucket = 'new';
                            $badgeText = 'Listing Updated';
                            $badgeClass = 'bg-stone-100 text-[#171717] border-black/10';
                        } else {
                            $streamBucket = 'new';
                            $badgeText = $isNew ? 'Just Listed' : 'New Listing';
                            $badgeClass = 'bg-[#171717] text-white border-[#171717]';
                        }

                        $imageSrc = $resolveMedia($property->hero_image ?? $property->image_path ?? null);
                        $routeKey = $property->slug ?? $property->id;
                    @endphp

                    <article data-bucket="{{ $streamBucket }}"
                             class="feed-card flex flex-col overflow-hidden rounded-3xl border border-black/10 bg-white shadow-sm transition hover:border-black/25">
                        <a href="{{ route('properties.show', $routeKey) }}"
                           class="relative block aspect-[4/3] w-full overflow-hidden bg-[#eae7e1]">
                            <img src="{{ $imageSrc }}"
                                 alt="{{ $property->title }}"
                                 class="h-full w-full object-cover transition duration-500 hover:scale-[1.03]">
                            <span class="absolute top-3 left-3 rounded-full border px-3 py-1 text-[11px] font-semibold backdrop-blur-sm {{ $badgeClass }}">
                                {{ $badgeText }}
                            </span>
                        </a>

                        <div class="flex flex-1 flex-col justify-between p-5">
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-[#5c5955]">
                                    <span class="font-medium text-[#171717]">{{ $property->category }} · {{ $property->location }}</span>
                                    <time datetime="{{ optional($property->updated_at ?? $property->created_at)->toIso8601String() }}">
                                        {{ optional($property->updated_at ?? $property->created_at)?->diffForHumans() }}
                                    </time>
                                </div>

                                <h2 class="mt-2 text-lg font-semibold tracking-tight text-[#171717]">
                                    <a href="{{ route('properties.show', $routeKey) }}" class="hover:underline decoration-[#98a227] decoration-2 underline-offset-4">
                                        {{ $property->title }}
                                    </a>
                                </h2>

                                <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-[#5c5955]">
                                    {{ $property->description }}
                                </p>

                                <div class="mt-3 flex flex-wrap gap-x-3 gap-y-1 text-xs font-medium text-[#171717]/80">
                                    <span>{{ $property->bedrooms }} beds</span>
                                    <span>{{ $property->bathrooms }} baths</span>
                                    <span>{{ number_format((int) $property->sqft) }} sqft</span>
                                    @if ($property->stories)
                                        <span>{{ $property->stories }} stories</span>
                                    @endif
                                </div>

                                @if ($property->tracker_title || $property->target_quarter || $progress > 0)
                                    <div class="mt-4 rounded-2xl bg-[#f4f2ee] p-3">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-medium text-[#171717]">
                                                {{ $property->tracker_title ?: 'Build Progress' }}
                                            </span>
                                            <span class="font-semibold text-[#171717]">
                                                {{ $progress }}%
                                                @if ($property->target_quarter)
                                                    <span class="font-normal text-[#5c5955]">· {{ $property->target_quarter }}</span>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-black/10">
                                            <div class="h-full rounded-full bg-[#98a227]" style="width: {{ min(100, max(0, $progress)) }}%"></div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="mt-5 flex items-center justify-between gap-3 border-t border-black/10 pt-4">
                                <p class="text-base font-semibold text-[#171717]">
                                    ${{ number_format((float) $property->price, 0) }}
                                </p>

                                <div class="flex items-center gap-2">
                                    @if ($isAdmin)
                                        <a href="{{ route('properties.edit', $routeKey) }}"
                                           class="rounded-full border border-black/15 px-3 py-1.5 text-xs font-medium text-[#171717] transition hover:bg-[#f4f2ee]">
                                            Edit
                                        </a>
                                    @endif
                                    <a href="{{ route('properties.show', $routeKey) }}"
                                       class="rounded-full bg-[#171717] px-3.5 py-1.5 text-xs font-medium text-white transition hover:bg-[#98a227]">
                                        Inspect &amp; Tour
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl border border-black/10 bg-white p-10 text-center">
                        <h2 class="text-lg font-semibold text-[#171717]">No updates match this stream</h2>
                        <p class="mt-1 text-sm text-[#5c5955]">Add a new property with a photo or reset your filters.</p>
                        <div class="mt-5 flex justify-center gap-3">
                            @if ($isAdmin)
                                <a href="{{ route('properties.create') }}"
                                   class="rounded-full bg-[#98a227] px-5 py-2.5 text-xs font-semibold text-white">
                                    + Add Property
                                </a>
                            @endif
                            <a href="{{ route('properties.feed') }}"
                               class="rounded-full border border-black/15 px-5 py-2.5 text-xs font-medium text-[#171717]">
                                Reset Feed
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if (method_exists($properties, 'links'))
                <div class="pt-6">
                    {{ $properties->links() }}
                </div>
            @endif
        </div>
    </main>

    <script>
        const modeButtons = document.querySelectorAll('.mode-btn');
        const modeInput = document.getElementById('feed-mode-input');
        const feedCards = document.querySelectorAll('.feed-card');

        function applyMode(mode) {
            if (modeInput) modeInput.value = mode;

            modeButtons.forEach((btn) => {
                const active = btn.dataset.modeBtn === mode;
                btn.classList.toggle('bg-[#171717]', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('bg-[#f4f2ee]', !active);
                btn.classList.toggle('text-[#171717]', !active);
            });

            feedCards.forEach((card) => {
                const matches = mode === 'all' || card.dataset.bucket === mode;
                card.classList.toggle('hidden', !matches);
            });
        }

        modeButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const nextMode = btn.dataset.modeBtn || 'all';
                applyMode(nextMode);
                const url = new URL(window.location.href);
                if (nextMode === 'all') {
                    url.searchParams.delete('mode');
                } else {
                    url.searchParams.set('mode', nextMode);
                }
                window.history.replaceState({}, '', url);
            });
        });

        applyMode(@json($activeMode));
    </script>
</body>
</html>
