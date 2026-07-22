<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGalleryRequest;
use App\Http\Requests\UpdateGalleryRequest;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleries = Gallery::get();
        return Inertia::render('backend/gallery/index', [
            'galleries' => $galleries,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return Inertia::render('backend/gallery/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGalleryRequest $request)
    {
       $data = $request->validated();

        // Handle image uploads
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('gallery', 'public');
                $imagePaths[] = $path;
            }
        }

        $data['images'] = $imagePaths;
        Gallery::create($data);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Gallery created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Gallery $gallery)
    {
          return Inertia::render('backend/gallery/show', [
            'gallery' => $gallery,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gallery $gallery)
    {
       return Inertia::render('backend/gallery/create', [
            'gallery' => $gallery,
            'isEdit' => true,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGalleryRequest $request, Gallery $gallery)
    {$data = $request->validated();

if ($request->hasFile('images')) {

    // Delete all old images
    if ($gallery->images) {
        foreach ($gallery->images as $image) {
            Storage::disk('public')->delete($image);
        }
    }

    // Upload new images
    $images = [];
    foreach ($request->file('images') as $file) {
        $images[] = $file->store('gallery', 'public');
    }

    $data['images'] = $images;

} else {

    // Keep existing images
    $data['images'] = $request->input('existing_images', $gallery->images ?? []);
}

$gallery->update($data);

return redirect()
    ->route('admin.galleries.index')
    ->with('success', 'Gallery updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Gallery $gallery)
{
    $images = $gallery->images;

    // Convert JSON string to array if needed
    if (is_string($images)) {
        $images = json_decode($images, true);
    }

    if (is_array($images)) {
        foreach ($images as $path) {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }

    $gallery->delete();

    return redirect()
        ->route('admin.galleries.index')
        ->with('success', 'Gallery deleted successfully.');
}
}
