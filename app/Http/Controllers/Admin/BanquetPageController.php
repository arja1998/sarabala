<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BanquetPage;
use Illuminate\Http\Request;

class BanquetPageController extends Controller
{
    public function index()
    {
        $banquets = BanquetPage::orderBy('serial')->get();

        return view('admin.banquet-page.index', compact('banquets'));
    }

    public function create()
    {
        return view('admin.banquet-page.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'title' => 'required|max:255',

            'slug' => 'required|unique:banquet_pages',

            'featured_image' => 'nullable|image',

            'status' => 'required',

            'serial' => 'required'

        ]);

        $image = null;

        if($request->hasFile('featured_image')){

            $image = time().'.'.$request->featured_image->extension();

            $request->featured_image->move(

                public_path('uploads/banquets'),

                $image

            );

        }

        BanquetPage::create([

            'title'=>$request->title,

            'slug'=>$request->slug,

            'featured_image'=>$image,

            'short_description'=>$request->short_description,

            'description'=>$request->description,

            'terms_conditions'=>$request->terms_conditions,

            'status'=>$request->status,

            'serial'=>$request->serial,

            'meta_title'=>$request->meta_title,

            'meta_keywords'=>$request->meta_keywords,

            'meta_description'=>$request->meta_description,

            'schema_data'=>$request->schema_data

        ]);

        return redirect()

            ->route('admin.banquet-pages.index')

            ->with('success','Banquet created successfully.');

    }

    public function edit(BanquetPage $banquetPage)
    {
        return view('admin.banquet-page.edit',compact('banquetPage'));
    }

    public function update(Request $request,BanquetPage $banquetPage)
    {
        $request->validate([

            'title'=>'required',

            'slug'=>'required|unique:banquet_pages,slug,'.$banquetPage->id,

        ]);

        $image = $banquetPage->featured_image;

        if($request->hasFile('featured_image')){

            if($image && file_exists(public_path('uploads/banquets/'.$image))){

                unlink(public_path('uploads/banquets/'.$image));

            }

            $image = time().'.'.$request->featured_image->extension();

            $request->featured_image->move(

                public_path('uploads/banquets'),

                $image

            );

        }

        $banquetPage->update([

            'title'=>$request->title,

            'slug'=>$request->slug,

            'featured_image'=>$image,

            'short_description'=>$request->short_description,

            'description'=>$request->description,

            'terms_conditions'=>$request->terms_conditions,

            'status'=>$request->status,

            'serial'=>$request->serial,

            'meta_title'=>$request->meta_title,

            'meta_keywords'=>$request->meta_keywords,

            'meta_description'=>$request->meta_description,

            'schema_data'=>$request->schema_data

        ]);

        return redirect()

            ->route('admin.banquet-pages.index')

            ->with('success','Banquet updated successfully.');

    }

    public function destroy(BanquetPage $banquetPage)
    {
        if(

            $banquetPage->featured_image &&

            file_exists(public_path('uploads/banquets/'.$banquetPage->featured_image))

        ){

            unlink(public_path('uploads/banquets/'.$banquetPage->featured_image));

        }

        $banquetPage->delete();

        return back()->with('success','Deleted successfully.');

    }
}


