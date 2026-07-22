<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommitteeRequest;
use App\Http\Requests\UpdateCommitteeRequest;
use App\Models\Committee;
use App\Models\Committy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class CommitteeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()
    {
        $members = Committy::latest()->get();

        return Inertia::render('backend/committee/index', [
            'members' => $members,
        ]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return Inertia::render('backend/committee/create', [
            'isEdit' => false,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
      public function store(StoreCommitteeRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('committeeies', 'public');
        }

        Committy::create($data);

        return redirect()->route('admin.committies.index')
            ->with('success', 'Member added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Committy $committy)
    {
        return Inertia::render('backend/committee/show', [
            'member' => $committy,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
     public function edit(Committy $committy)
    {
        return Inertia::render('backend/committee/create', [
            'member' => $committy,
            'isEdit' => true,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCommitteeRequest $request,Committy $committy) {
        $data = $request->validated();

        if ($request->hasFile('image')) {

            if ($committy->image && Storage::disk('public')->exists($committy->image)
            ) {
                Storage::disk('public')->delete($committy->image);
            }

            $data['image'] = $request->file('image')
                ->store('committies', 'public');
        }

        $committy->update($data);

        return redirect()->route('admin.committies.index')
            ->with('success', 'Member updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
     public function destroy(Committy $committy)
    {
        if (
            $committy->image &&
            Storage::disk('public')->exists($committy->image)
        ) {
            Storage::disk('public')->delete($committy->image);
        }

        $committy->delete();

        return redirect()->route('admin.committies.index')
            ->with('success', 'Member deleted successfully.');
    }
}
