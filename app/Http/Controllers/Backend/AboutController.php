<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAbouttRequest;
use App\Http\Requests\UpdateAboutRequest;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $abouts=About::first();
        // dd($abouts);
        return Inertia::render('backend/about/index',['about'=>$abouts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAbouttRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(About $about)
    {
        return Inertia::render('backend/about/show',['about'=>$about]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(About $about)
    {
        $about = About::first();
        return Inertia::render('backend/about/create', [
            'about' => $about,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
      public function update(UpdateAboutRequest $request, About $about)
    {
        $data = $request->validated();

        /**
         * Delete old images from storage
         */
        if (!empty($about->images)) {
            foreach ($about->images as $image) {
                if (Storage::disk('public')->exists($image)) {
                    Storage::disk('public')->delete($image);
                }
            }
        }

        /**
         * Upload new images
         */
        $images = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $images[] = $file->store('abouts', 'public');
            }
        }

        $data['images'] = $images;

        $about->update($data);

        return redirect()
            ->route('admin.abouts.index')
            ->with('success', 'About updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
        public function destroy(About $about)
    {
        if (!empty($about->images)) {
            foreach ($about->images as $image) {
                if (Storage::disk('public')->exists($image)) {
                    Storage::disk('public')->delete($image);
                }
            }
        }

        $about->delete();

        return redirect()
            ->route('admin.abouts.index')
            ->with('success', 'About deleted successfully.');
    }

}
