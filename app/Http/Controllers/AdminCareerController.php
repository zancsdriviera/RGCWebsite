<?php

namespace App\Http\Controllers;

use App\Models\CareerContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\CareerPageSetting;

class AdminCareerController extends Controller
{
    /**
     * Display the uploaded career images.
     */
    public function index()
    {
        $careers = CareerContent::latest()->get();

        $careerSettings = CareerPageSetting::firstOrCreate([]);

        return view('admin.admin_careers', compact(
            'careers',
            'careerSettings'
        ));
    }

    /**
     * Store a new career image.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'career_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:20240',
        ]);

        if ($request->hasFile('career_image')) {
            $path = $request->file('career_image')->store('careers', 'public');
            CareerContent::create(['career_image' => $path]);
        }

        return back()->with('success', 'Job post added successfully!');
    }

    /**
     * Update an existing career image.
     */
    public function update(Request $request, CareerContent $career)
    {
        $validated = $request->validate([
            'career_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        if ($request->hasFile('career_image')) {
            // delete old image if exists
            if ($career->career_image && Storage::disk('public')->exists($career->career_image)) {
                Storage::disk('public')->delete($career->career_image);
            }

            $path = $request->file('career_image')->store('careers', 'public');
            $career->update(['career_image' => $path]);
        }

        return back()->with('success', 'Job post updated successfully!');
    }

    /**
     * Delete the specified career image.
     */
    public function destroy(CareerContent $career)
    {
        if ($career->career_image && Storage::disk('public')->exists($career->career_image)) {
            Storage::disk('public')->delete($career->career_image);
        }

        $career->delete();
        return back()->with('success', 'Job post deleted successfully!');
    }
    public function updateApplicationLink(Request $request)
    {
        $validated = $request->validate([
            'application_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $settings = CareerPageSetting::firstOrCreate([]);

        $settings->update([
            'application_url' => $validated['application_url'] ?: null,
        ]);

        return back()->with('success', 'Application link updated successfully!');
    }
}
