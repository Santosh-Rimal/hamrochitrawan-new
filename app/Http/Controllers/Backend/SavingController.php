<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSavingRequest;
use App\Http\Requests\UpdateSavingRequest;
use App\Models\Saving;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SavingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         return Inertia::render('backend/saving/index', [
            'savings' => Saving::latest()->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('backend/saving/create', [
            'isEdit' => false
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSavingRequest $request)
    {
         $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('savings', 'public');
        }

        Saving::create($validated);

        return redirect()
            ->route('admin.savings.index')
            ->with('success', 'Saving Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Saving $saving)
    {
        return Inertia::render('backend/saving/show', [
            'saving' => $saving
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Saving $saving)
    {
         return Inertia::render('backend/saving/create', [
            'saving' => $saving,
            'isEdit' => true
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSavingRequest $request, Saving $saving)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {

            if ($saving->image) {
                Storage::disk('public')->delete($saving->image);
            }

            $validated['image'] = $request->file('image')
                ->store('savings', 'public');
        }

        $saving->update($validated);

        return redirect()
            ->route('admin.savings.index')
            ->with('success', 'Saving Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Saving $saving)
    {
         if ($saving->image) {
            Storage::disk('public')->delete($saving->image);
        }

        $saving->delete();

        return redirect()
            ->route('admin.savings.index')
            ->with('success', 'Saving Deleted Successfully');
    }
}
