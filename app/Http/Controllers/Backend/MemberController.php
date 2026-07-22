<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = Member::orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.backend.member.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('livewire.backend.member.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMemberRequest $request)
    {
        $validated=$request->validated();
         if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')
            ->store('members', 'public');
        }

          Member::create($validated);
            return redirect()->route('admin.members.index')->with('success','Members Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
            return view('livewire.backend.member.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        return view('livewire.backend.member.edit', compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMemberRequest $request, Member $member)
    {
       $validated = $request->validated();

    if ($request->hasFile('image')) {

        // Delete old image
        if ($member->image) {
            Storage::disk('public')->delete($member->image);
        }

        // Upload new image
        $validated['image'] = $request->file('image')
            ->store('members', 'public');
    }

    $member->update($validated);

    return redirect()
        ->route('admin.members.index')
        ->with('success', 'Member Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
       if($member->image){
            $imagePath = str_replace('/storage/', '', $member->image);
            Storage::disk('public')->delete($imagePath);
        }
        $member->delete();
       return redirect()->route('admin.members.index')->with('success','Members Deleted Successfully');
    }
}
