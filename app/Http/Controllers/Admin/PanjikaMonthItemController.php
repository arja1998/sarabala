<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Panjika;
use App\Models\PanjikaMonth;
use App\Models\PanjikaMonthItem;
use Illuminate\Http\Request;

class PanjikaMonthItemController extends Controller
{
    public function index(Panjika $panjika, PanjikaMonth $month)
    {
        $items = $month->items()->get();

        return view(
            'admin.panjikas.month-items.index',
            compact(
                'panjika',
                'month',
                'items'
            )
        );
    }

    public function store(Request $request, Panjika $panjika, PanjikaMonth $month)
    {
        $request->validate([
            'date' => 'required',
            'day' => 'required',
            'time' => 'required',
            'description' => 'nullable',
            'serial' => 'required|integer',
            'status' => 'required|boolean',
        ]);

        PanjikaMonthItem::create([

            'panjika_month_id' => $month->id,

            'date' => $request->date,

            'day' => $request->day,

            'time' => $request->time,

            'description' => $request->description,

            'serial' => $request->serial,

            'status' => $request->status,

        ]);

        return back()->with(
            'success',
            'Muhurat added successfully.'
        );
    }

    public function update(Request $request, Panjika $panjika, PanjikaMonth $month, PanjikaMonthItem $item)
    {
        $request->validate([
            'date' => 'required',
            'day' => 'required',
            'time' => 'required',
            'description' => 'nullable',
            'serial' => 'required|integer',
            'status' => 'required|boolean',
        ]);

        $item->update($request->only([
            'date',
            'day',
            'time',
            'description',
            'serial',
            'status'
        ]));

        return back()->with(
            'success',
            'Muhurat updated successfully.'
        );
    }

    public function destroy(Panjika $panjika, PanjikaMonth $month, PanjikaMonthItem $item)
    {
        $item->delete();

        return back()->with(
            'success',
            'Muhurat deleted successfully.'
        );
    }
}