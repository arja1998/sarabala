<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Panjika;
use App\Models\PanjikaMonth;
use Illuminate\Http\Request;

class PanjikaMonthController extends Controller
{
    public function index(Panjika $panjika)
    {
        $months = $panjika->months()->get();

        return view(
            'admin.panjikas.months.index',
            compact('panjika', 'months')
        );
    }

    public function store(Request $request, Panjika $panjika)
    {
        $request->validate([
            'title' => 'required|max:255',
            'serial' => 'nullable|integer',
            'status' => 'required|boolean',
        ]);

        PanjikaMonth::create([
            'panjika_id' => $panjika->id,
            'title'      => $request->title,
            'serial'     => $request->serial ?? 1,
            'status'     => $request->status,
        ]);

        return back()->with('success', 'Month added successfully.');
    }

    public function update(Request $request, Panjika $panjika, PanjikaMonth $month)
    {
        $request->validate([
            'title' => 'required|max:255',
            'serial' => 'nullable|integer',
            'status' => 'required|boolean',
        ]);

        $month->update([
            'title'  => $request->title,
            'serial' => $request->serial,
            'status' => $request->status,
        ]);

        return back()->with('success', 'Month updated successfully.');
    }

    public function destroy(Panjika $panjika, PanjikaMonth $month)
    {
        $month->delete();

        return back()->with('success', 'Month deleted successfully.');
    }
}