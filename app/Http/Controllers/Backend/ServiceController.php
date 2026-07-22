<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
       $services = Service::with('category')
        ->when($request->search, function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->search . '%');
        })
        ->when($request->category, function ($query) use ($request) {
            $query->where('category_id', $request->category);
        })
        ->when($request->active !== null && $request->active !== '', function ($query) use ($request) {
            $query->where('is_active', $request->active);
        })
        ->orderBy(
            $request->get('sort', 'order'),
            $request->get('direction', 'asc')
        )
        ->paginate(10)
        ->withQueryString();

    return Inertia::render('backend/services/index', [
        'services' => $services,
        'categories' => ServiceCategory::select('id', 'title')->get(),
        'filters' => [
            'search' => $request->search,
            'category' => $request->category,
            'active' => $request->active,
            'sort' => $request->get('sort', 'order'),
            'direction' => $request->get('direction', 'asc'),
        ],
    ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('backend/services/create', [
            'categories' => ServiceCategory::select('id', 'title')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreServiceRequest $request)
    {
        $validated =  $request->validated();
           $slug = Str::slug($validated['name']);
        // Ensure uniqueness
        $count = Service::where('slug', $slug)->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }
         $validated['slug'] = $slug;
// dd($validated);
        // $service->slug = $slug;
$service=new Service($validated);
        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('services/images', 'public');
            $service->image = $path;
        }

        // Handle meta_image upload
        if ($request->hasFile('meta_image')) {
            $path = $request->file('meta_image')->store('services/meta', 'public');
            $service->meta_image = $path;
        }

        $service->save();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        return Inertia::render('backend/services/show', [
            'service' => $service->load('category'),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return Inertia::render('backend/services/create', [
            'service' => $service,
            'categories' => ServiceCategory::select('id', 'title')->get(),
            'isEdit'=>true,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
public function update(UpdateServiceRequest $request, Service $service)
{
    $validated = $request->validated();

    // Update slug if the name has changed
    if ($service->name !== $validated['name']) {

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $i = 1;

        while (
            Service::where('slug', $slug)
                ->where('id', '!=', $service->id)
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $i++;
        }

        $validated['slug'] = $slug;
    }

    $service->fill($validated);

    // Update service image
    if ($request->hasFile('image')) {

        if ($service->image && Storage::disk('public')->exists($service->image)) {
            Storage::disk('public')->delete($service->image);
        }

        $service->image = $request->file('image')
            ->store('services/images', 'public');
    }else{
        unset($service->image);
    }

    // Update meta image
    if ($request->hasFile('meta_image')) {

        if ($service->meta_image && Storage::disk('public')->exists($service->meta_image)) {
            Storage::disk('public')->delete($service->meta_image);
        }

        $service->meta_image = $request->file('meta_image')
            ->store('services/meta', 'public');
    }else{
        unset($service->meta_image);
    }

    $service->save();

    return redirect()
        ->route('admin.services.index')
        ->with('success', 'Service updated successfully.');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        // Delete associated images
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        if ($service->meta_image) {
            Storage::disk('public')->delete($service->meta_image);
        }
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }
}
