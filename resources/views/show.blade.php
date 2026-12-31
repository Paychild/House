<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $property->title }} — Houseland</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f2ee] text-[#171717] antialiased">

    @php
        $routeKey = $property->slug ?? $property->id;
        $progress = (int) ($property->build_progress ?? 0);
        $imageSrc = empty($property->hero_image)
            ? 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'
            : (\Illuminate\Support\Str::startsWith($property->hero_image, ['http://', 'https://'])
                ? $property->hero_image
                : \Illuminate\Support\Facades\Storage::url($property->hero_image));
    @endphp

    <header class="site-wrap pt-5 pb-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight text-[#171717]">
                Houseland
            </a>

            <nav class="flex items-center gap-5 text-sm font-medium text-[#171717]/80">
                <a href="{{ route('home') }}" class="transition hover:text-[#171717]">Home</a>
                <a href="{{ route('properties.index') }}" class="transition hover:text-[#171717]">Listings</a>
                <a href="{{ route('properties.feed') }}" class="transition hover:text-[#171717]">Feed</a>
                <a href="{{ route('properties.create') }}"
                   class="rounded-full bg-[#98a227] px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-[#848d20]">
                    + Add Property
                </a>
            </nav>
        </div>
    </header>

    <main class="site-wrap pb-20 pt-3">
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-[#98a227]/35 bg-[#98a227]/12 px-4 py-3 text-sm font-medium text-[#171717]">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('properties.index') }}" class="text-sm font-medium text-[#5c5955] hover:text-[#171717]">
                &larr; Back to Listings
            </a>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('properties.edit', $routeKey) }}"
                   class="rounded-full border border-black/15 bg-white px-4 py-2 text-xs font-semibold text-[#171717] transition hover:bg-[#eae7e1]">
                    Edit Listing
                </a>
                <form method="POST" action="{{ route('properties.destroy', $routeKey) }}"
                      onsubmit="return confirm('Delete this property and its uploaded image?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="rounded-full border border-red-300 bg-red-50 px-4 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            {{-- Left: Photo, Specs, Description --}}
            <div class="space-y-6 lg:col-span-8">
                <div class="overflow-hidden rounded-3xl border border-black/10 bg-white shadow-sm">
                    <div class="aspect-[16/10] w-full overflow-hidden bg-stone-200">
                        <img src="{{ $imageSrc }}" alt="{{ $property->title }}" class="h-full w-full object-cover">
                    </div>

                    <div class="p-6 sm:p-8">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <span class="rounded-full bg-[#f4f2ee] px-3.5 py-1 text-xs font-semibold text-[#171717]">
                                {{ $property->category }}
                            </span>
                            <span class="text-xs text-[#5c5955]">{{ $property->location }}</span>
                        </div>

                        <div class="mt-3 flex flex-wrap items-baseline justify-between gap-4">
                            <h1 class="text-3xl font-semibold tracking-tight text-[#171717]">
                                {{ $property->title }}
                            </h1>
                            <p class="text-2xl font-semibold text-[#171717]">
                                ${{ number_format((float) $property->price, 0) }}
                            </p>
                        </div>

                        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
                            <div class="rounded-2xl bg-[#f4f2ee] p-3.5">
                                <p class="text-xs text-[#5c5955]">Bedrooms</p>
                                <p class="mt-0.5 text-base font-semibold">{{ $property->bedrooms }}</p>
                            </div>
                            <div class="rounded-2xl bg-[#f4f2ee] p-3.5">
                                <p class="text-xs text-[#5c5955]">Bathrooms</p>
                                <p class="mt-0.5 text-base font-semibold">{{ $property->bathrooms }}</p>
                            </div>
                            <div class="rounded-2xl bg-[#f4f2ee] p-3.5">
                                <p class="text-xs text-[#5c5955]">Area</p>
                                <p class="mt-0.5 text-base font-semibold">{{ number_format((int) $property->sqft) }} sqft</p>
                            </div>
                            <div class="rounded-2xl bg-[#f4f2ee] p-3.5">
                                <p class="text-xs text-[#5c5955]">Stories</p>
                                <p class="mt-0.5 text-base font-semibold">{{ $property->stories ?? 1 }}</p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h2 class="text-sm font-semibold uppercase tracking-wider text-[#5c5955]">Overview</h2>
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#171717]/85">
                                {{ $property->description }}
                            </p>
                        </div>

                        @if ($property->tracker_title || $property->target_quarter || $progress > 0)
                            <div class="mt-6 rounded-2xl border border-black/10 bg-[#f4f2ee] p-4">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-semibold text-[#171717]">
                                        {{ $property->tracker_title ?: 'Build Progress' }}
                                    </span>
                                    <span class="font-semibold text-[#171717]">
                                        {{ $progress }}%
                                        @if ($property->target_quarter)
                                            <span class="font-normal text-[#5c5955]">· {{ $property->target_quarter }}</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-black/10">
                                    <div class="h-full rounded-full bg-[#98a227]" style="width: {{ min(100, max(0, $progress)) }}%"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Right: Book a Tour --}}
            <aside class="lg:col-span-4">
                <div class="sticky top-6 rounded-3xl border border-black/10 bg-white p-6 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#98a227]">Schedule</p>
                    <h2 class="mt-1 text-xl font-semibold text-[#171717]">Book a Property Tour</h2>
                    <p class="mt-1 text-xs text-[#5c5955]">Request an in-person or virtual walkthrough.</p>

                    @if ($errors->any())
                        <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 p-3 text-xs text-red-700">
                            <ul class="list-disc pl-4 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('tours.store') }}" class="mt-4 space-y-3.5">
                        @csrf
                        <input type="hidden" name="property_id" value="{{ $property->id }}">

                        <div>
                            <label for="tour_name" class="mb-1 block text-xs font-medium text-[#5c5955]">Full Name</label>
                            <input id="tour_name" name="name" type="text" required value="{{ old('name') }}"
                                   class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                        </div>

                        <div>
                            <label for="tour_email" class="mb-1 block text-xs font-medium text-[#5c5955]">Email</label>
                            <input id="tour_email" name="email" type="email" required value="{{ old('email') }}"
                                   class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                        </div>

                        <div>
                            <label for="tour_phone" class="mb-1 block text-xs font-medium text-[#5c5955]">Phone (optional)</label>
                            <input id="tour_phone" name="phone" type="text" value="{{ old('phone') }}"
                                   class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                        </div>

                        <div>
                            <label for="preferred_date" class="mb-1 block text-xs font-medium text-[#5c5955]">Preferred Date</label>
                            <input id="preferred_date" name="preferred_date" type="date" required value="{{ old('preferred_date') }}"
                                   class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                        </div>

                        <div>
                            <label for="tour_notes" class="mb-1 block text-xs font-medium text-[#5c5955]">Notes</label>
                            <textarea id="tour_notes" name="notes" rows="3"
                                      class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-[#171717] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#98a227]">
                            Request Tour
                        </button>
                    </form>
                </div>
            </aside>
        </div>
    </main>
</body>
</html>
