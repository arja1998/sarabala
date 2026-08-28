<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BanquetPackage;
use App\Models\BanquetPackageItem;
use Illuminate\Http\Request;

class BanquetPackageItemController extends Controller
{
    public function index(BanquetPackage $package)
    {
        $items = $package->items()
            ->orderBy('serial')
            ->get();

        return view(
            'admin.banquet-package-item.index',
            compact(
                'package',
                'items'
            )
        );
    }

    public function create(BanquetPackage $package)
    {
        return view(
            'admin.banquet-package-item.create',
            compact('package')
        );
    }

    public function store(Request $request, BanquetPackage $package)
    {
        $request->validate([

            'duration'=>'required',

            'price'=>'required|numeric',

            'serial'=>'required|integer'

        ]);

        BanquetPackageItem::create([

            'banquet_package_id'=>$package->id,

            'duration'=>$request->duration,

            'kitchen_entry'=>$request->kitchen_entry,

            'price'=>$request->price,

            'serial'=>$request->serial,

            'status'=>$request->status

        ]);

        return redirect()

            ->route('admin.package-items.index',$package->id)

            ->with('success','Item added successfully.');

    }

    public function edit(BanquetPackage $package,BanquetPackageItem $item)
    {
        return view(
            'admin.banquet-package-item.edit',
            compact(
                'package',
                'item'
            )
        );
    }

    public function update(Request $request,BanquetPackage $package,BanquetPackageItem $item)
    {
        $request->validate([

            'duration'=>'required',

            'price'=>'required'

        ]);

        $item->update([

            'duration'=>$request->duration,

            'kitchen_entry'=>$request->kitchen_entry,

            'price'=>$request->price,

            'serial'=>$request->serial,

            'status'=>$request->status

        ]);

        return redirect()

            ->route('admin.package-items.index',$package->id)

            ->with('success','Updated successfully.');

    }

    public function destroy(BanquetPackage $package,BanquetPackageItem $item)
    {
        $item->delete();

        return back()

            ->with('success','Deleted successfully.');

    }
}