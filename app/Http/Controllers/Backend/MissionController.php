<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMissionRequest;
use App\Http\Requests\UpdateMissionRequest;
use App\Models\Mission;
use Inertia\Inertia;

class MissionController extends Controller
{
    /**
     * Display the resource.
     */
    public function index()
    {
        $mission = Mission::first();

        return Inertia::render('backend/mission/index', [
            'mission' => $mission,
        ]);
    }

    /**
     * Show create page.
     */
    public function create()
    {
        return Inertia::render('backend/mission/create', [
            'isEdit' => false,
        ]);
    }

    /**
     * Store mission.
     */
    public function store(StoreMissionRequest $request)
    {
        Mission::create($request->validated());

        return redirect()
            ->route('admin.missions.index')
            ->with('success', 'Mission created successfully.');
    }

    /**
     * Show mission.
     */
    public function show(Mission $mission)
    {
        return Inertia::render('backend/mission/show', [
            'mission' => $mission,
        ]);
    }

    /**
     * Show edit page.
     */
    public function edit(Mission $mission)
    {
        return Inertia::render('backend/mission/create', [
            'mission' => $mission,
            'isEdit' => true,
        ]);
    }

    /**
     * Update mission.
     */
    public function update(UpdateMissionRequest $request, Mission $mission)
    {
        $mission->update($request->validated());

        return redirect()
            ->route('admin.missions.index')
            ->with('success', 'Mission updated successfully.');
    }

    /**
     * Delete mission.
     */
    public function destroy(Mission $mission)
    {
        $mission->delete();

        return redirect()
            ->route('admin.missions.index')
            ->with('success', 'Mission deleted successfully.');
    }
}