<?php

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

Route::get('/', function (Request $request) {
    $query = Property::query();

    if ($request->filled('type')) {
        $query->where('category', 'like', '%' . $request->string('type') . '%');
    }

    if ($request->filled('location')) {
        $query->where('location', 'like', '%' . $request->string('location') . '%');
    }

    if ($request->filled('bedrooms')) {
        $query->where('bedrooms', '>=', (int) $request->input('bedrooms'));
    }

    match ($request->input('price')) {
        'under-500k' => $query->where('price', '<', 500000),
        '500k-1m'    => $query->whereBetween('price', [500000, 1000000]),
        '1m-plus'    => $query->where('price', '>', 1000000),
        default      => null,
    };

    return view('home', [
        'properties' => $query->latest()->take(6)->get(),
    ]);
})->name('home');

Route::get('/properties', function (Request $request) {
    $query = Property::query();

    if ($request->filled('category')) {
        $query->where('category', $request->string('category'));
    }

    if ($request->filled('location')) {
        $query->where('location', 'like', '%' . $request->string('location') . '%');
    }

    $categories = Property::query()
        ->select('category')
        ->whereNotNull('category')
        ->distinct()
        ->orderBy('category')
        ->pluck('category');

    $curated = Property::query()
        ->latest()
        ->take(3)
        ->get();

    return view('properties.index', [
        'properties' => $query->latest()->paginate(9),
        'categories' => $categories,
        'curated'    => $curated,
        'search'     => $request->input('location', ''),
    ]);
})->name('properties.index');

Route::get('/properties/feed', function (Request $request) {
    $query = Property::query();

    if ($request->filled('category')) {
        $query->where('category', $request->string('category'));
    }

    if ($request->filled('location')) {
        $query->where('location', 'like', '%' . $request->string('location') . '%');
    }

    return view('properties.feed', [
        'properties' => $query->latest()->paginate(9),
        'categories' => Property::query()->select('category')->whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
        'curated'    => Property::query()->latest()->take(3)->get(),
        'search'     => $request->input('location', ''),
    ]);
})->name('properties.feed');

Route::get('/properties/create', function () {
    return view('properties.create');
})->name('properties.create');

Route::post('/properties', function (Request $request) {
    $validated = $request->validate([
        'title'          => ['required', 'string', 'max:255'],
        'category'       => ['required', 'string', 'max:100'],
        'location'       => ['required', 'string', 'max:255'],
        'price'          => ['required', 'numeric', 'min:0'],
        'bedrooms'       => ['required', 'integer', 'min:0'],
        'bathrooms'      => ['required', 'integer', 'min:0'],
        'sqft'           => ['required', 'integer', 'min:0'],
        'stories'        => ['nullable', 'integer', 'min:0'],
        'hero_image'     => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        'description'    => ['required', 'string'],
        'build_progress' => ['nullable', 'integer', 'min:0', 'max:100'],
        'tracker_title'  => ['nullable', 'string', 'max:120'],
        'target_quarter' => ['nullable', 'string', 'max:60'],
    ]);

    $imagePath = $request->file('hero_image')->store('properties', 'public');

    $baseSlug = Str::slug($validated['title']);
    $slug = $baseSlug !== '' ? $baseSlug : 'property';
    if (Property::where('slug', $slug)->exists()) {
        $slug .= '-' . now()->timestamp;
    }

$property = Property::create([
    ...$validated,
    'stories'    => $validated['stories'] ?? 1,
    'slug'       => $slug,
    'hero_image' => $imagePath,
]);


    return redirect()
        ->route('properties.show', $property->slug)
        ->with('success', 'Property and image saved.');
})->name('properties.store');

Route::get('/properties/{slug}/edit', function (string $slug) {
    $property = Property::where('slug', $slug)
        ->orWhere('id', is_numeric($slug) ? (int) $slug : 0)
        ->firstOrFail();

    return view('properties.edit', compact('property'));
})->name('properties.edit');

Route::match(['put', 'patch'], '/properties/{slug}', function (Request $request, string $slug) {
    $property = Property::where('slug', $slug)
        ->orWhere('id', is_numeric($slug) ? (int) $slug : 0)
        ->firstOrFail();

    $validated = $request->validate([
        'title'          => ['required', 'string', 'max:255'],
        'category'       => ['required', 'string', 'max:100'],
        'location'       => ['required', 'string', 'max:255'],
        'price'          => ['required', 'numeric', 'min:0'],
        'bedrooms'       => ['required', 'integer', 'min:0'],
        'bathrooms'      => ['required', 'integer', 'min:0'],
        'sqft'           => ['required', 'integer', 'min:0'],
        'stories'        => ['nullable', 'integer', 'min:0'],
        'hero_image'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        'description'    => ['required', 'string'],
        'build_progress' => ['nullable', 'integer', 'min:0', 'max:100'],
        'tracker_title'  => ['nullable', 'string', 'max:120'],
        'target_quarter' => ['nullable', 'string', 'max:60'],
    ]);

    $imagePath = $property->hero_image;

    if ($request->hasFile('hero_image')) {
        $newPath = $request->file('hero_image')->store('properties', 'public');

        if (
            $property->hero_image
            && !Str::startsWith($property->hero_image, ['http://', 'https://'])
            && Storage::disk('public')->exists($property->hero_image)
        ) {
            Storage::disk('public')->delete($property->hero_image);
        }

        $imagePath = $newPath;
    }

    $newSlug = $property->slug;
    if ($validated['title'] !== $property->title) {
        $candidate = Str::slug($validated['title']) ?: 'property';
        if (Property::where('slug', $candidate)->where('id', '!=', $property->id)->exists()) {
            $candidate .= '-' . $property->id;
        }
        $newSlug = $candidate;
    }

$property->update([
    ...$validated,
    'stories'    => $validated['stories'] ?? $property->stories ?? 1,
    'slug'       => $newSlug,
    'hero_image' => $imagePath,
]);


    return redirect()
        ->route('properties.show', $property->slug)
        ->with('success', 'Property updated and image synced.');
})->name('properties.update');

Route::delete('/properties/{slug}', function (string $slug) {
    $property = Property::where('slug', $slug)
        ->orWhere('id', is_numeric($slug) ? (int) $slug : 0)
        ->firstOrFail();

    if (
        $property->hero_image
        && !Str::startsWith($property->hero_image, ['http://', 'https://'])
        && Storage::disk('public')->exists($property->hero_image)
    ) {
        Storage::disk('public')->delete($property->hero_image);
    }

    $property->delete();

    return redirect()
        ->route('properties.index')
        ->with('success', 'Property and uploaded image deleted.');
})->name('properties.destroy');

Route::get('/properties/{slug}', function (string $slug) {
    $property = Property::where('slug', $slug)
        ->orWhere('id', is_numeric($slug) ? (int) $slug : 0)
        ->firstOrFail();

    return view('properties.show', compact('property'));
})->name('properties.show');

Route::get('/tours', function () {
    return redirect()->route('properties.index');
})->name('tours.index');

Route::post('/tours', function (Request $request) {
    $validated = $request->validate([
        'property_id'    => ['required', 'exists:properties,id'],
        'name'           => ['required', 'string', 'max:255'],
        'email'          => ['required', 'email', 'max:255'],
        'phone'          => ['nullable', 'string', 'max:40'],
        'preferred_date' => ['required', 'date'],
        'notes'          => ['nullable', 'string', 'max:1000'],
    ]);

    DB::table('tour_requests')->insert([
        ...$validated,
        'user_id'    => auth()->id(),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return back()->with('success', 'Tour request submitted. We will confirm your viewing shortly.');
})->name('tours.store');
