<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MakeupService;
use Illuminate\Http\Request;

class MakeupServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = MakeupService::orderBy('sort_order')->get();

        return view('admin.makeup.service.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.makeup.service.create');
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sort_order' => 'required|integer',
            'status' => 'required',
        ]);

        MakeupService::create([
            'title' => $request->title,
            'sort_order' => $request->sort_order,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.admin.makeup-services.index')
            ->with('success', 'Service created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('admin.admin.makeup-services.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $service = MakeupService::findOrFail($id);

        return view('admin.makeup.service.edit', compact('service'));
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, string $id)
    {
        $service = MakeupService::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'sort_order' => 'required|integer',
            'status' => 'required',
        ]);

        $service->update([
            'title' => $request->title,
            'sort_order' => $request->sort_order,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.admin.makeup-services.index')
            ->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(string $id)
    {
        $service = MakeupService::findOrFail($id);

        $service->delete();

        return redirect()
            ->route('admin.admin.makeup-services.index')
            ->with('success', 'Service deleted successfully.');
    }
}