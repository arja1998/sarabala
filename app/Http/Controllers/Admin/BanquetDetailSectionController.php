<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BanquetPage;
use App\Models\BanquetDetailSection;
use Illuminate\Http\Request;

class BanquetDetailSectionController extends Controller
{
    public function index(BanquetPage $banquetPage)
    {
        $sections = $banquetPage->detailSections()
            ->orderBy('serial')
            ->get();

        return view(
            'admin.banquet-detail-section.index',
            compact('banquetPage', 'sections')
        );
    }

    public function create(BanquetPage $banquetPage)
    {
        return view(
            'admin.banquet-detail-section.create',
            compact('banquetPage')
        );
    }

    public function store(Request $request, BanquetPage $banquetPage)
    {
        $request->validate([
            'title' => 'required',
            'serial' => 'required|integer'
        ]);

        BanquetDetailSection::create([

            'banquet_page_id' => $banquetPage->id,

            'title' => $request->title,

            'serial' => $request->serial,

            'status' => $request->status

        ]);

        return redirect()
            ->route('admin.detail-sections.index',$banquetPage->id)
            ->with('success','Section created successfully.');
    }

    public function edit(BanquetPage $banquetPage,BanquetDetailSection $section)
    {
        return view(
            'admin.banquet-detail-section.edit',
            compact(
                'banquetPage',
                'section'
            )
        );
    }

    public function update(Request $request,BanquetPage $banquetPage,BanquetDetailSection $section)
    {
        $request->validate([
            'title'=>'required'
        ]);

        $section->update([

            'title'=>$request->title,

            'serial'=>$request->serial,

            'status'=>$request->status

        ]);

        return redirect()
            ->route('admin.detail-sections.index',$banquetPage->id)
            ->with('success','Updated successfully.');
    }

    public function destroy(BanquetPage $banquetPage,BanquetDetailSection $section)
    {
        $section->delete();

        return back()->with('success','Deleted successfully.');
    }
}