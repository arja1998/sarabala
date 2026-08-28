<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::orderBy('serial')->get();

        return view('admin.service.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.service.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([

            'title'        => 'required|max:255',

            'description'  => 'required',

            'button_text'  => 'required|max:255',

            'button_link'  => 'nullable|max:255',

            'serial'       => 'required|integer',

            'status'       => 'required|boolean',

        ]);

        Service::create([

            'title'        => $request->title,

            'description'  => $request->description,

            'button_text'  => $request->button_text,

            'button_link'  => $request->button_link,

            'serial'       => $request->serial,

            'status'       => $request->status,

        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        return view('admin.service.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([

            'title'        => 'required|max:255',

            'description'  => 'required',

            'button_text'  => 'required|max:255',

            'button_link'  => 'nullable|max:255',

            'serial'       => 'required|integer',

            'status'       => 'required|boolean',

        ]);

        $service->update([

            'title'        => $request->title,

            'description'  => $request->description,

            'button_text'  => $request->button_text,

            'button_link'  => $request->button_link,

            'serial'       => $request->serial,

            'status'       => $request->status,

        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service deleted successfully.');
    }
}