<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         return Inertia::render('backend/report/index', [
            'reports' => Report::latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return Inertia::render('backend/report/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReportRequest $request)
    {
        $path = $request->file('file')->store('reports', 'public');

        Report::create([
            'title' => $request->title,
            'file' => $path,
        ]);

        return redirect()->route('admin.reports.index')
            ->with('success','Report created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        return Inertia::render('backend/report/show',[
            'report'=>$report
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Report $report)
    {
        return Inertia::render('backend/report/create', [
            'report' => $report
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReportRequest $request, Report $report)
    {
          if($request->hasFile('file')){

            Storage::disk('public')->delete($report->file);

            $report->file = $request->file('file')->store('reports','public');
        }

        $report->title=$request->title;

        $report->save();

        return redirect()->route('admin.reports.index')
            ->with('success','Updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report)
    {
        Storage::disk('public')->delete($report->file);

        $report->delete();

        return back()->with('success','Deleted.');
    }
}
