<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MakeupPackage;
use App\Models\MakeupPackageItem;
use Illuminate\Http\Request;

class MakeupPackageItemController extends Controller
{
    public function index()
    {
        $items = MakeupPackageItem::with('package.service')
            ->orderBy('sort_order')
            ->get();

        return view('admin.makeup.package-item.index', compact('items'));
    }

    public function create()
    {
        $packages = MakeupPackage::with('service')
            ->where('status', 1)
            ->orderBy('package_name')
            ->get();

        return view('admin.makeup.package-item.create', compact('packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'package_id' => 'required|exists:makeup_packages,id',
            'brand_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'sort_order' => 'required|integer',
            'status' => 'required|boolean',
        ]);

        MakeupPackageItem::create([
            'package_id' => $request->package_id,
            'brand_name' => $request->brand_name,
            'price' => $request->price,
            'sort_order' => $request->sort_order,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.admin.makeup-package-items.index')
            ->with('success', 'Package item added successfully.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.admin.makeup-package-items.index');
    }

    public function edit(string $id)
    {
        $item = MakeupPackageItem::findOrFail($id);

        $packages = MakeupPackage::with('service')
            ->where('status', 1)
            ->orderBy('package_name')
            ->get();

        return view('admin.makeup.package-item.edit', compact('item', 'packages'));
    }

    public function update(Request $request, string $id)
    {
        $item = MakeupPackageItem::findOrFail($id);

        $request->validate([
            'package_id' => 'required|exists:makeup_packages,id',
            'brand_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'sort_order' => 'required|integer',
            'status' => 'required|boolean',
        ]);

        $item->update([
            'package_id' => $request->package_id,
            'brand_name' => $request->brand_name,
            'price' => $request->price,
            'sort_order' => $request->sort_order,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.admin.makeup-package-items.index')
            ->with('success', 'Package item updated successfully.');
    }

    public function destroy(string $id)
    {
        $item = MakeupPackageItem::findOrFail($id);

        $item->delete();

        return redirect()
            ->route('admin.admin.makeup-package-items.index')
            ->with('success', 'Package item deleted successfully.');
    }
}