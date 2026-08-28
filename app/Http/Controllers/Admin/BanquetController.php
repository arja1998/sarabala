<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banquet;
use Illuminate\Http\Request;

class BanquetController extends Controller
{
    public function index()
    {
        $banquets = Banquet::orderBy('serial')->get();

        return view('admin.banquet.index', compact('banquets'));
    }

    public function create()
    {
        return view('admin.banquet.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'serial' => 'required|integer',
        ]);

        $image = $request->file('image');
        $imageName = time().'.'.$image->getClientOriginalExtension();

        $image->move(public_path('uploads/banquets'), $imageName);

        Banquet::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => 'uploads/banquets/'.$imageName,
            'serial' => $request->serial,
            'status' => 1,
        ]);

        return redirect()->route('admin.banquets.index')
            ->with('success','Banquet added successfully.');
    }

    // public function show(Banquet $banquet)
    // {
    //     //
    // }

    public function edit(Banquet $banquet)
    {
        return view('admin.banquet.edit', compact('banquet'));
    }

    public function update(Request $request, Banquet $banquet)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'serial' => 'required|integer',
        ]);

        $imagePath = $banquet->image;

        if($request->hasFile('image'))
        {
            if(file_exists(public_path($banquet->image)))
            {
                unlink(public_path($banquet->image));
            }

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/banquets'),$imageName);

            $imagePath = 'uploads/banquets/'.$imageName;
        }

        $banquet->update([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'serial' => $request->serial,
        ]);

        return redirect()->route('admin.banquets.index')
            ->with('success','Banquet updated successfully.');
    }

    public function destroy(Banquet $banquet)
    {
        if(file_exists(public_path($banquet->image)))
        {
            unlink(public_path($banquet->image));
        }

        $banquet->delete();

        return redirect()->route('admin.banquets.index')
            ->with('success','Banquet deleted successfully.');
    }
}