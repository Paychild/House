<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Add Property — Houseland</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f4f2ee] text-[#171717] antialiased">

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
                   class="font-semibold text-[#171717] underline decoration-[#98a227] decoration-2 underline-offset-8">
                    + Add Property
                </a>
            </nav>
        </div>
    </header>

    <main class="site-wrap pb-20 pt-3">
        <div class="mx-auto max-w-4xl">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-[#98a227]">New Entry</p>
                    <h1 class="mt-1 text-3xl font-semibold tracking-tight text-[#171717]">Add Property</h1>
                </div>
                <a href="{{ route('properties.feed') }}" class="text-sm font-medium text-[#5c5955] hover:text-[#171717]">
                    Back to Feed
                </a>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('properties.store') }}"
                  enctype="multipart/form-data"
                  class="space-y-6 rounded-3xl border border-black/10 bg-white p-6 shadow-sm sm:p-8">
                @csrf

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="title" class="mb-1 block text-xs font-semibold text-[#5c5955]">Title</label>
                        <input id="title" name="title" type="text" required value="{{ old('title') }}"
                               placeholder="Lekki Courtyard Residence"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                    </div>

                    <div>
                        <label for="category" class="mb-1 block text-xs font-semibold text-[#5c5955]">Category</label>
                        <input id="category" name="category" type="text" required value="{{ old('category') }}"
                               placeholder="Apartment, Duplex, Plot"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                    </div>

                    <div>
                        <label for="location" class="mb-1 block text-xs font-semibold text-[#5c5955]">Location</label>
                        <input id="location" name="location" type="text" required value="{{ old('location') }}"
                               placeholder="Lekki Phase 1, Lagos"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                    </div>

                    <div>
                        <label for="price" class="mb-1 block text-xs font-semibold text-[#5c5955]">Price (USD)</label>
                        <input id="price" name="price" type="number" step="0.01" required value="{{ old('price') }}"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                    </div>

                    <div>
                        <label for="sqft" class="mb-1 block text-xs font-semibold text-[#5c5955]">Area (sqft)</label>
                        <input id="sqft" name="sqft" type="number" required value="{{ old('sqft') }}"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                    </div>

                    <div>
                        <label for="bedrooms" class="mb-1 block text-xs font-semibold text-[#5c5955]">Bedrooms</label>
                        <input id="bedrooms" name="bedrooms" type="number" required value="{{ old('bedrooms') }}"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                    </div>

                    <div>
                        <label for="bathrooms" class="mb-1 block text-xs font-semibold text-[#5c5955]">Bathrooms</label>
                        <input id="bathrooms" name="bathrooms" type="number" step="0.5" required value="{{ old('bathrooms') }}"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                    </div>

                    <div>
                        <label for="stories" class="mb-1 block text-xs font-semibold text-[#5c5955]">Stories</label>
                        <input id="stories" name="stories" type="number" min="1" value="{{ old('stories', 1) }}"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                    </div>

                    <div>
                        <label for="build_progress" class="mb-1 block text-xs font-semibold text-[#5c5955]">Build Progress (%)</label>
                        <input id="build_progress" name="build_progress" type="number" min="0" max="100" value="{{ old('build_progress', 0) }}"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                    </div>

                    <div>
                        <label for="tracker_title" class="mb-1 block text-xs font-semibold text-[#5c5955]">Tracker Milestone</label>
                        <input id="tracker_title" name="tracker_title" type="text" value="{{ old('tracker_title') }}"
                               placeholder="Interior Fit-Out"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                    </div>

                    <div>
                        <label for="target_quarter" class="mb-1 block text-xs font-semibold text-[#5c5955]">Target Quarter</label>
                        <input id="target_quarter" name="target_quarter" type="text" value="{{ old('target_quarter') }}"
                               placeholder="Q3 2027"
                               class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">
                    </div>
                </div>

                <div>
                    <label for="description" class="mb-1 block text-xs font-semibold text-[#5c5955]">Description</label>
                    <textarea id="description" name="description" rows="4" required
                              class="w-full rounded-xl bg-[#f4f2ee] px-3.5 py-2.5 text-sm outline-none focus:ring-1 focus:ring-[#171717]/30">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div class="rounded-2xl border border-black/10 bg-[#f4f2ee] p-4">
                        <label for="hero_image" class="block text-xs font-semibold text-[#171717]">Hero Image</label>
                        <input id="hero_image" name="hero_image" type="file" accept="image/*"
                               class="mt-3 block w-full text-xs text-[#5c5955]">
                    </div>

                    <div class="rounded-2xl border border-black/10 bg-[#f4f2ee] p-4">
                        <label for="hero_video" class="block text-xs font-semibold text-[#171717]">Apartment Video Tour</label>
                        <input id="hero_video" name="hero_video" type="file" accept="video/mp4,video/webm,video/quicktime"
                               class="mt-3 block w-full text-xs text-[#5c5955]">
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                    <a href="{{ route('properties.index') }}"
                       class="rounded-full border border-black/15 px-5 py-2.5 text-sm font-medium text-[#171717] hover:bg-[#f4f2ee]">
                        Cancel
                    </a>
                    <button type="submit"
                            class="rounded-full bg-[#98a227] px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-[#848d20]">
                        Publish Property
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
