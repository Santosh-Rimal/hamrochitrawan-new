<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceCategoryRequest;
use App\Http\Requests\UpdateServiceCategoryRequest;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ServiceCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    return Inertia::render('backend/services/category', [
        'categories' => ServiceCategory::latest()->get(),
        'isEdit' => false,
    ]);
}

public function edit( ServiceCategory $servicescategory)
{
    return Inertia::render('backend/services/category', [
        'categories' => ServiceCategory::latest()->get(),
        'category' => $servicescategory,
        'isEdit' => true,
    ]);
}


public function store(StoreServiceCategoryRequest $request)
{

    ServiceCategory::create($request->only('title'));

    return redirect()->route('admin.servicescategories.store')
        ->with('success', 'Category created successfully.');
}

public function update(UpdateServiceCategoryRequest $request, ServiceCategory $servicescategory)
{
    $servicescategory->update($request->only('title'));

    return redirect()
        ->route('admin.servicescategories.index')
        ->with('success', 'Category updated successfully.');
}


public function destroy(ServiceCategory $servicescategory)
{
    $servicescategory->delete();

    return redirect()
        ->route('admin.servicescategories.index')
        ->with('success', 'Category deleted successfully.');
}
}
