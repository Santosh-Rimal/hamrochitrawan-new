<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVisionRequest;
use App\Http\Requests\UpdateVisionRequest;
use App\Models\Vision;
use Inertia\Inertia;

class VisionController extends Controller
{
    /**
     * Display the resource.
     */
    public function index()
    {
        $vision = Vision::first();

        return Inertia::render('backend/vision/index', [
            'vision' => $vision,
        ]);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return Inertia::render('backend/vision/create', [
            'isEdit' => false,
        ]);
    }

    /**
     * Store a newly created resource.
     */
    public function store(StoreVisionRequest $request)
    {
        Vision::create($request->validated());

        return redirect()
            ->route('admin.visions.index')
            ->with('success', 'Vision created successfully.');
    }

    /**
     * Display the resource.
     */
    public function show(Vision $vision)
    {
        return Inertia::render('backend/vision/show', [
            'vision' => $vision,
        ]);
    }

    /**
     * Show edit form.
     */
    public function edit(Vision $vision)
    {
        return Inertia::render('backend/vision/create', [
            'vision' => $vision,
            'isEdit' => true,
        ]);
    }

    /**
     * Update the resource.
     */
    public function update(UpdateVisionRequest $request, Vision $vision)
    {
        $vision->update($request->validated());

        return redirect()
            ->route('admin.visions.index')
            ->with('success', 'Vision updated successfully.');
    }

    /**
     * Delete the resource.
     */
    public function destroy(Vision $vision)
    {
        $vision->delete();

        return redirect()
            ->route('admin.visions.index')
            ->with('success', 'Vision deleted successfully.');
    }
}