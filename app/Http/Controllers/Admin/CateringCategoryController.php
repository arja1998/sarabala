<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CateringCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CateringCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = CateringCategory::oldest()->get();

        return view(
            'admin.catering.category.index',
            compact('categories')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.catering.category.create');
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255|unique:catering_categories,title',
            'slug' => 'nullable|unique:catering_categories,slug',
        ]);

        CateringCategory::create([
            'title'             => $request->title,
            'slug'              => $request->slug ?: Str::slug($request->title),
            'hero_title'        => $request->hero_title,
            'hero_description'  => $request->hero_description,
            'meta_title'        => $request->meta_title,
            'meta_description'  => $request->meta_description,
            'meta_keywords'     => $request->meta_keywords,
            'schema_data'       => $request->schema_data,
            'sort_order'        => $request->sort_order ?? 0,
            'status'            => $request->status ? 1 : 0,
        ]);

        return redirect()
            ->route('admin.category.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CateringCategory $category)
    {
        return view(
            'admin.catering.category.edit',
            compact('category')
        );
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, CateringCategory $category)
    {
        $request->validate([
            'title' => 'required|max:255|unique:catering_categories,title,' . $category->id,
            'slug' => 'nullable|unique:catering_categories,slug,' . $category->id,
        ]);

        $category->update([
            'title'             => $request->title,
            'slug'              => $request->slug ?: Str::slug($request->title),
            'hero_title'        => $request->hero_title,
            'hero_description'  => $request->hero_description,
            'meta_title'        => $request->meta_title,
            'meta_description'  => $request->meta_description,
            'meta_keywords'     => $request->meta_keywords,
            'schema_data'       => $request->schema_data,
            'sort_order'        => $request->sort_order ?? 0,
            'status'            => $request->status ? 1 : 0,
        ]);

        return redirect()
            ->route('admin.category.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(CateringCategory $category)
    {
        $category->delete();

        return redirect()
            ->route('admin.category.index')
            ->with('success', 'Category deleted successfully.');
    }
}