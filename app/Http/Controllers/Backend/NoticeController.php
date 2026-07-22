<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoticeRequest;
use App\Http\Requests\UpdateNoticeRequest;
use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;


class NoticeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notices = Notice::orderBy('created_at', 'desc')->paginate(10);
        return view('livewire.backend.news.index', compact('notices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('livewire.backend.news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNoticeRequest $request)

    {
        // dd($request->validated());
        $validated = $request->validated();
        // Handle file upload if image is provided
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('notices', 'public');
            $validated['image'] = $path;
        }
        // dd($validated);

        // Create the notice
        Notice::create($validated);

        return redirect()->route('admin.notices.index')->with('success', 'Notice created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Notice $notice)
    {
        return view('livewire.backend.news.show', compact('notice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Notice $notice)
    {
        return view('livewire.backend.news.edit', [
            'notice' => $notice,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNoticeRequest $request, Notice $notice)
    {
       $data=$request->all();
      if($request->hasFile('image')){
          if ($notice->image && Storage::disk('public')->exists($notice->image)) {
            Storage::disk('public')->delete($notice->image);
        }
        $data['image'] = $request->file('image')
            ->store('notices', 'public');
      }else {
        unset($data['image']); // Keep existing image
    }
     $notice->update($data);

    return redirect()
        ->route('admin.notices.index')
        ->with('success', 'Notice updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Notice $notice)
    {
        // dd($notice);
        // Delete the notice
        if($notice->image){
            $imagePath = str_replace('/storage/', '', $notice->image);
            Storage::disk('public')->delete($imagePath);
        }
        $notice->delete();
        return redirect()->route('admin.notices.index')->with('success', 'Notice deleted successfully.');
    }
}
