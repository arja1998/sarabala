<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BanquetPage;
use App\Models\BanquetPackage;
use Illuminate\Http\Request;

class BanquetPackageController extends Controller
{
    public function index(BanquetPage $banquetPage)
    {
        $packages = $banquetPage->packages()
            ->orderBy('serial')
            ->get();

        return view(
            'admin.banquet-package.index',
            compact(
                'banquetPage',
                'packages'
            )
        );
    }

    public function create(BanquetPage $banquetPage)
    {
        return view(
            'admin.banquet-package.create',
            compact('banquetPage')
        );
    }

    public function store(Request $request, BanquetPage $banquetPage)
    {
        $request->validate([

            'title'=>'required',

            'serial'=>'required|integer'

        ]);

        BanquetPackage::create([

            'banquet_page_id'=>$banquetPage->id,

            'title'=>$request->title,

            'serial'=>$request->serial,

            'status'=>$request->status

        ]);

        return redirect()

            ->route('admin.banquet-packages.index',$banquetPage->id)

            ->with('success','Package created successfully.');

    }

    public function edit(BanquetPage $banquetPage,BanquetPackage $package)
    {
        return view(
            'admin.banquet-package.edit',
            compact(
                'banquetPage',
                'package'
            )
        );
    }

    public function update(Request $request,BanquetPage $banquetPage,BanquetPackage $package)
    {
        $request->validate([

            'title'=>'required',

            'serial'=>'required|integer'

        ]);

        $package->update([

            'title'=>$request->title,

            'serial'=>$request->serial,

            'status'=>$request->status

        ]);

        return redirect()

            ->route('admin.banquet-packages.index',$banquetPage->id)

            ->with('success','Updated successfully.');

    }

    public function destroy(BanquetPage $banquetPage,BanquetPackage $package)
    {
        $package->delete();

        return back()

            ->with('success','Deleted successfully.');

    }
}