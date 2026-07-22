<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDownloadRequest;
use App\Http\Requests\UpdateDownloadRequest;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class DownloadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         return Inertia::render('backend/download/index', [
            'downloads' => Download::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return Inertia::render('backend/download/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDownloadRequest $request)
    {
          $path = $request->file('file')->store('downloads', 'public');

        Download::create([
            'title' => $request->title,
            'file' => $path,
        ]);

        return redirect()->route('admin.downloads.index')
            ->with('success','Download created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Download $download)
    {
       return Inertia::render('backend/download/show',[
            'download'=>$download
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Download $download)
    {
        return Inertia::render('backend/download/create', [
            'download' => $download
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDownloadRequest $request, Download $download)
    {
         if($request->hasFile('file')){

            Storage::disk('public')->delete($download->file);

            $download->file = $request->file('file')->store('downloads','public');
        }

        $download->title=$request->title;

        $download->save();

        return redirect()->route('admin.downloads.index')
            ->with('success','Updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Download $download)
    {
       Storage::disk('public')->delete($download->file);

        $download->delete();

        return back()->with('success','Deleted.');
    }
}
