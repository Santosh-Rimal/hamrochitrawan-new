<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactController extends Controller
{
    /**
     * Display a listing of the contact messages.
     */
    public function index()
    {
        $contacts = Contact::latest()->get();

        return Inertia::render('backend/contact', [
            'contacts' => $contacts,
        ]);
    }

    /**
     * Show the form for creating a new resource (not used).
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage (handled by frontend form).
     */
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Display the specified contact message.
     */
    public function show(Contact $contact)
    {
        // The frontend will mark as read via a separate call,
        // but we could also do it here if needed.
        return Inertia::render('backend/showcontact',[
            'contact' => $contact,
        ]);
    }

    /**
     * Show the form for editing the specified resource (not used).
     */
    public function edit(Contact $contact)
    {
        abort(404);
    }

    /**
     * Update the specified resource in storage (optional).
     */
    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'is_read' => 'sometimes|boolean',
        ]);

        $contact->update($validated);

        return redirect()->back()->with('success', 'सन्देश अपडेट गरियो।');
    }

    /**
     * Remove the specified contact message from storage.
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('admin.contacts.index')
            ->with('success', 'सन्देश सफलतापूर्वक मेटियो।');
    }
}