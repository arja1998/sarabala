<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MakeupPortfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MakeupPortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $portfolios = MakeupPortfolio::orderBy('sort_order')->latest()->get();

        return view('admin.makeup.portfolio.index', compact('portfolios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.makeup.portfolio.create');
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $imageName = time().'_'.uniqid().'.'.$image->getClientOriginalExtension();

            $destination = public_path('uploads/makeup/portfolio');

            if (!File::exists($destination)) {
                File::makeDirectory($destination,0755,true);
            }

            $image->move($destination,$imageName);
        }

        MakeupPortfolio::create([
            'image' => $imageName,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        return redirect()
            ->route('admin.makeup-portfolios.index')
            ->with('success','Portfolio image added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('admin.makeup-portfolios.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $portfolio = MakeupPortfolio::findOrFail($id);

        return view('admin.makeup.portfolio.edit',compact('portfolio'));
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, string $id)
    {
        $portfolio = MakeupPortfolio::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('image')) {

            $oldImage = public_path('uploads/makeup/portfolio/'.$portfolio->image);

            if(File::exists($oldImage)){
                File::delete($oldImage);
            }

            $file = $request->file('image');

            $imageName = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();

            $destination = public_path('uploads/makeup/portfolio');

            if(!File::exists($destination)){
                File::makeDirectory($destination,0755,true);
            }

            $file->move($destination,$imageName);

            $portfolio->image = $imageName;
        }

        $portfolio->sort_order = $request->sort_order ?? 0;

        $portfolio->save();

        return redirect()
            ->route('admin.makeup-portfolios.index')
            ->with('success','Portfolio image updated successfully.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(string $id)
    {
        $portfolio = MakeupPortfolio::findOrFail($id);

        $file = public_path('uploads/makeup/portfolio/'.$portfolio->image);

        if(File::exists($file)){
            File::delete($file);
        }

        $portfolio->delete();

        return redirect()
            ->route('admin.makeup-portfolios.index')
            ->with('success','Portfolio image deleted successfully.');
    }
}