<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhotographyCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PhotographyCategoryController extends Controller
{
    /**
     * Display all categories
     */
    public function index()
    {
        $categories = PhotographyCategory::orderBy('sort_order')
                        ->latest()
                        ->get();

        return view(
            'admin.photography.categories.index',
            compact('categories')
        );
    }

    /**
     * Create Form
     */
    public function create()
    {
        return view('admin.photography.categories.create');
    }

    /**
     * Store
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255|unique:photography_categories,title',
            'hero_title' => 'required|max:255',
            'hero_description' => 'required',
            'meta_title' => 'nullable|max:255',
            'meta_description' => 'nullable',
            'meta_keywords' => 'nullable',
            'schema_data' => 'nullable',
            'sort_order' => 'nullable|integer',
        ]);

        PhotographyCategory::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'hero_title' => $request->hero_title,
            'hero_description' => $request->hero_description,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
            'schema_data' => $request->schema_data,
            'sort_order' => $request->sort_order ?? 0,
            'status' => $request->status ?? 1,
        ]);

        return redirect()
            ->route('admin.photography.categories.index')
            ->with('success', 'Photography Category created successfully.');
    }

    /**
     * Edit Form
     */
    public function edit(PhotographyCategory $category)
    {
        return view(
            'admin.photography.categories.edit',
            compact('category')
        );
    }

    /**
     * Update
     */
    public function update(Request $request, PhotographyCategory $category)
    {
        $request->validate([
            'title' => 'required|max:255|unique:photography_categories,title,' . $category->id,
            'hero_title' => 'required|max:255',
            'hero_description' => 'required',
            'meta_title' => 'nullable|max:255',
            'meta_description' => 'nullable',
            'meta_keywords' => 'nullable',
            'schema_data' => 'nullable',
            'sort_order' => 'nullable|integer',
        ]);

        $category->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'hero_title' => $request->hero_title,
            'hero_description' => $request->hero_description,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
            'schema_data' => $request->schema_data,
            'sort_order' => $request->sort_order ?? 0,
            'status' => $request->status ?? 1,
        ]);

        return redirect()
            ->route('admin.photography.categories.index')
            ->with('success', 'Photography Category updated successfully.');
    }

    /**
     * Delete
     */
    public function destroy(PhotographyCategory $category)
    {
        $category->delete();

        return redirect()
            ->route('admin.photography.categories.index')
            ->with('success', 'Photography Category deleted successfully.');
    }
}