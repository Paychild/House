<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\TourRequest;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function welcome()
    {
        $heroProperty = Property::latest()->first();
        return view('properties.welcome', compact('heroProperty'));
    }

    public function index(Request $request)
    {
        $category = $request->string('category')->toString();
        $search = $request->string('q')->toString();

        $query = Property::query();

        if ($category && $category !== 'All') {
            $query->where('category', $category);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $curated = (clone $query)->where('ai_curated', true)->latest()->get();
        $tracker = Property::whereNotNull('tracker_title')->latest()->first();
        $categories = ['All', 'Villas', 'Penthouses', 'Apartments', 'Off-Plan'];

        return view('properties.feed', compact('curated', 'tracker', 'categories', 'category', 'search'));
    }

    public function show(Property $property)
    {
        return view('properties.show', compact('property'));
    }

    public function scheduleTour(Request $request, Property $property)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'preferred_date' => ['required', 'date'],
        ]);

        TourRequest::create($data + ['property_id' => $property->id]);

        return back()->with('status', 'Tour request sent for ' . $property->title . '.');
    }
}
