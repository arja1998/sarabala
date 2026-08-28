<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = Blog::latest()->get();

        return view('admin.blog.index', compact('blogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.blog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'               => 'required|max:255',
            'image'               => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'short_description'   => 'required',
            'description'         => 'required',
            'author'              => 'required|max:255',
            'publish_date'        => 'required|date',
            'meta_title'          => 'nullable|max:255',
            'meta_keywords'       => 'nullable',
            'meta_description'    => 'nullable',
            'schema_data'         => 'nullable',
            'serial'              => 'required|integer',
            'status'              => 'required|boolean',
        ]);

        $image = $request->file('image');

        $imageName = time().'.'.$image->getClientOriginalExtension();

        $image->move(public_path('uploads/blogs'), $imageName);

        Blog::create([

            'title' => $request->title,

            'slug' => Str::slug($request->title),

            'image' => 'uploads/blogs/'.$imageName,

            'short_description' => $request->short_description,

            'description' => $request->description,

            'author' => $request->author,

            'publish_date' => $request->publish_date,

            'meta_title' => $request->meta_title,

            'meta_keywords' => $request->meta_keywords,

            'meta_description' => $request->meta_description,

            'schema_data' => $request->schema_data,

            'serial' => $request->serial,

            'status' => $request->status,

        ]);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success','Blog created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Blog $blog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        return view('admin.blog.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title'               => 'required|max:255',
            'image'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'short_description'   => 'required',
            'description'         => 'required',
            'author'              => 'required|max:255',
            'publish_date'        => 'required|date',
            'meta_title'          => 'nullable|max:255',
            'meta_keywords'       => 'nullable',
            'meta_description'    => 'nullable',
            'schema_data'         => 'nullable',
            'serial'              => 'required|integer',
            'status'              => 'required|boolean',
        ]);

        $imagePath = $blog->image;

        if($request->hasFile('image'))
        {
            if(file_exists(public_path($blog->image)))
            {
                unlink(public_path($blog->image));
            }

            $image = $request->file('image');

            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('uploads/blogs'), $imageName);

            $imagePath = 'uploads/blogs/'.$imageName;
        }

        $blog->update([

            'title' => $request->title,

            'slug' => Str::slug($request->title),

            'image' => $imagePath,

            'short_description' => $request->short_description,

            'description' => $request->description,

            'author' => $request->author,

            'publish_date' => $request->publish_date,

            'meta_title' => $request->meta_title,

            'meta_keywords' => $request->meta_keywords,

            'meta_description' => $request->meta_description,

            'schema_data' => $request->schema_data,

            'serial' => $request->serial,

            'status' => $request->status,

        ]);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success','Blog updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Blog $blog)
    {
        if(file_exists(public_path($blog->image)))
        {
            unlink(public_path($blog->image));
        }

        $blog->delete();

        return redirect()
            ->route('admin.blogs.index')
            ->with('success','Blog deleted successfully.');
    }


public function upload(Request $request)
{
    if ($request->hasFile('upload')) {

        $destination = $_SERVER['DOCUMENT_ROOT'] . '/uploads/editor/';

        if (!file_exists($destination)) {
            mkdir($destination, 0777, true);
        }

        $file = $request->file('upload');

        $filename = time() . '_' . $file->getClientOriginalName();

        move_uploaded_file(
            $file->getRealPath(),
            $destination . $filename
        );

        return response()->json([
            'uploaded' => true,
            'url' => asset('uploads/editor/' . $filename)
        ]);
    }

    return response()->json([
        'uploaded' => false,
        'error' => [
            'message' => 'Upload failed'
        ]
    ], 400);
}
}