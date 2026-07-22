<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class LoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $loans=Loan::latest()->get();
        return Inertia::render('backend/loan/index', [
            'loans' => $loans,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('backend/loan/create', [
            'isEdit' => false,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLoanRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('loans', 'public');
        }

        Loan::create($validated);

        return redirect()
            ->route('admin.loans.index')
            ->with('success', 'Loan Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Loan $loan)
    {
         return Inertia::render('backend/loan/show', [
            'loan' => $loan,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Loan $loan)
    {
        return Inertia::render('backend/loan/create', [
            'loan' => $loan,
            'isEdit' => true,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLoanRequest $request, Loan $loan)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {

            if (
                $loan->image &&
                Storage::disk('public')->exists($loan->image)
            ) {
                Storage::disk('public')->delete($loan->image);
            }

            $validated['image'] = $request->file('image')
                ->store('loans', 'public');
        }

        $loan->update($validated);

        return redirect()
            ->route('admin.loans.index')
            ->with('success', 'Loan Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Loan $loan)
    {
        if (
            $loan->image &&
            Storage::disk('public')->exists($loan->image)
        ) {
            Storage::disk('public')->delete($loan->image);
        }

        $loan->delete();

        return redirect()
            ->route('admin.loans.index')
            ->with('success', 'Loan Deleted Successfully');
    }
}
