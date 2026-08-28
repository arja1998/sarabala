<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhotographyCategory;
use App\Models\PhotographyPackage;
use Illuminate\Http\Request;

class PhotographyCategoryPackageController extends Controller
{
    public function edit(PhotographyCategory $category)
    {
        $packages = PhotographyPackage::where('status',1)
            ->orderBy('package_name')
            ->get();

        return view(
            'admin.photography.category-package.edit',
            compact('category','packages')
        );
    }

    public function update(Request $request, PhotographyCategory $category)
    {
        $category->packages()->sync(
            $request->packages ?? []
        );

        return redirect()
            ->back()
            ->with(
                'success',
                'Packages assigned successfully.'
            );
    }
}