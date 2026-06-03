<?php

namespace App\Http\Controllers;

use App\Models\Screenshot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;


class ScreenshotController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $screenshots = Screenshot::latest()->get()->map(function ($screenshot) {
            return [
                'id' => $screenshot->id,
                'image_url' => $screenshot->image_url,
                'original_name' => $screenshot->original_name,
                'file_size' => $screenshot->file_size,
                'created_at' => $screenshot->created_at->format('Y-m-d H:i'),
            ];
        });
    
        return Inertia::render('Screenshots', [
            'screenshots' => $screenshots
        ]);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png|max:5000'
        ]);
    
        foreach ($request->file('images') as $file) {
            $path = $file->store('screenshots', 'public');
    
            Screenshot::create([
                'image_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
            ]);
        }
    
        return redirect()->route('screenshots.index')->with('success', 'Images uploaded.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Screenshot $screenshot)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png|max:5000'
        ]);

        // Delete old file
        if (Storage::disk('public')->exists($screenshot->image_path)) {
            Storage::disk('public')->delete($screenshot->image_path);
        }

        $file = $request->file('image');
        $path = $file->store('screenshots', 'public');

        $screenshot->update([
            'image_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
        ]);

        return redirect()->route('screenshots.index')
            ->with('success', 'Screenshot updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Screenshot $screenshot)
    {
        // Delete file
        if (Storage::disk('public')->exists($screenshot->image_path)) {
            Storage::disk('public')->delete($screenshot->image_path);
        }

        $screenshot->delete();

        return redirect()->route('screenshots.index')
            ->with('success', 'Screenshot deleted successfully.');
    }



    public function bulkDestroy(Request $request)
{
    // Validate that ids is an array and not empty
    $ids = $request->input('ids', []);
    
    if (empty($ids)) {
        return back()->with('error', 'Nothing selected to delete.');
    }

    // 1. Get the records
    $screenshots = Screenshot::whereIn('id', $ids)->get();

    // 2. Delete the physical files
    foreach ($screenshots as $screenshot) {
        if ($screenshot->image_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($screenshot->image_path);
        }
    }

    // 3. Delete from Database
    Screenshot::whereIn('id', $ids)->delete();

    return back()->with('success', count($ids) . ' screenshots deleted.');
}
}
