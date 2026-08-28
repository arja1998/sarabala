<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BanquetDetailSection;
use App\Models\BanquetDetailItem;
use Illuminate\Http\Request;

class BanquetDetailItemController extends Controller
{
    public function index(BanquetDetailSection $section)
    {
        $items = $section->items()
            ->orderBy('serial')
            ->get();

        return view(
            'admin.banquet-detail-item.index',
            compact(
                'section',
                'items'
            )
        );
    }

    public function create(BanquetDetailSection $section)
    {
        return view(
            'admin.banquet-detail-item.create',
            compact('section')
        );
    }

    public function store(Request $request, BanquetDetailSection $section)
    {
        $request->validate([

            'title'=>'required',

            'value'=>'required',

            'serial'=>'required|integer'

        ]);

        BanquetDetailItem::create([

            'banquet_detail_section_id'=>$section->id,

            'title'=>$request->title,

            'value'=>$request->value,

            'serial'=>$request->serial,

            'status'=>$request->status

        ]);

        return redirect()

            ->route('admin.detail-items.index',$section->id)

            ->with('success','Item added successfully.');

    }

    public function edit(BanquetDetailSection $section,BanquetDetailItem $item)
    {
        return view(
            'admin.banquet-detail-item.edit',
            compact(
                'section',
                'item'
            )
        );
    }

    public function update(Request $request,BanquetDetailSection $section,BanquetDetailItem $item)
    {
        $request->validate([

            'title'=>'required',

            'value'=>'required'

        ]);

        $item->update([

            'title'=>$request->title,

            'value'=>$request->value,

            'serial'=>$request->serial,

            'status'=>$request->status

        ]);

        return redirect()

            ->route('admin.detail-items.index',$section->id)

            ->with('success','Updated successfully.');

    }

    public function destroy(BanquetDetailSection $section,BanquetDetailItem $item)
    {
        $item->delete();

        return back()

            ->with('success','Deleted successfully.');

    }
}