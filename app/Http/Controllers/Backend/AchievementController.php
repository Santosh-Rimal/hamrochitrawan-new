<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAchievementRequest;
use App\Http\Requests\UpdateAchievementRequest;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AchievementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $achievements = Achievement::orderBy('order')->orderBy('id')->get();
        return Inertia::render('backend/achivment/index', [
            'achievements' => $achievements,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return Inertia::render('backend/achivment/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAchievementRequest $request)
    {
       $validated = $request->validated();
        Achievement::create($validated);
        return redirect()->route('admin.achivements.index')
            ->with('success', 'Achievement created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Achievement $achivement)
    {
        return Inertia::render('backend/achivment/show', [
            'achievement' => $achivement,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Achievement $achivement)
    {
       return Inertia::render('backend/achivment/create', [
            'achievement' => $achivement,
            'isEdit' => true,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAchievementRequest $request, Achievement $achivement)
    {
         $validated = $request->validated();
        $achivement->update($validated);
        return redirect()->route('admin.achivements.index')
            ->with('success', 'Achievement updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Achievement $achivement)
    {
         $achivement->delete();
        return redirect()->route('admin.achivements.index')
            ->with('success', 'Achievement deleted successfully.');
    }
}
