<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MakeupPackage;
use App\Models\MakeupService;
use Illuminate\Http\Request;

class MakeupPackageController extends Controller
{
    public function index()
    {
        $packages = MakeupPackage::with('service')
            ->orderBy('sort_order')
            ->get();

        return view('admin.makeup.package.index', compact('packages'));
    }

    public function create()
    {
        $services = MakeupService::where('status', 1)
            ->orderBy('sort_order')
            ->get();

        return view('admin.makeup.package.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'makeup_service_id' => 'required|exists:makeup_services,id',
            'package_name'      => 'required|max:255',
            'sort_order'        => 'required|integer',
            'status'            => 'required',
        ]);

        MakeupPackage::create($request->all());

        return redirect()
            ->route('admin.admin.makeup-packages.index')
            ->with('success', 'Package created successfully.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.admin.makeup-packages.index');
    }

    public function edit(string $id)
    {
        $package = MakeupPackage::findOrFail($id);

        $services = MakeupService::where('status', 1)
            ->orderBy('sort_order')
            ->get();

        return view('admin.makeup.package.edit', compact('package', 'services'));
    }

    public function update(Request $request, string $id)
    {
        $package = MakeupPackage::findOrFail($id);

        $request->validate([
            'makeup_service_id' => 'required|exists:makeup_services,id',
            'package_name'      => 'required|max:255',
            'sort_order'        => 'required|integer',
            'status'            => 'required',
        ]);

        $package->update($request->all());

        return redirect()
            ->route('admin.admin.makeup-packages.index')
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(string $id)
    {
        $package = MakeupPackage::findOrFail($id);

        $package->delete();

        return redirect()
            ->route('admin.admin.makeup-packages.index')
            ->with('success', 'Package deleted successfully.');
    }
}