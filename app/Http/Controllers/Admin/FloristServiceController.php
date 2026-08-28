<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FloristPage;
use App\Models\FloristService;
use Illuminate\Http\Request;

class FloristServiceController extends Controller
{
    public function index()
    {
        $page = FloristPage::first();

        $services = FloristService::orderBy('serial')->get();

        return view(
            'admin.florist-service.index',
            compact(
                'page',
                'services'
            )
        );
    }

    public function create()
    {
        return view('admin.florist-service.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'title'=>'required',

            'description'=>'nullable',

            'button_text'=>'nullable',

            'button_link'=>'nullable',

            'image'=>'nullable|image|mimes:jpg,jpeg,png,webp',

            'serial'=>'required|integer'

        ]);

        $filename = null;

        if($request->hasFile('image')){

            $filename=time().'.'.$request->image->extension();

            $request->image->move(

                public_path('uploads/florist'),

                $filename

            );

        }

        FloristService::create([

            'florist_page_id'=>FloristPage::first()->id,

            'title'=>$request->title,

            'description'=>$request->description,

            'button_text'=>$request->button_text,

            'button_link'=>$request->button_link,

            'image'=>$filename,

            'serial'=>$request->serial,

            'status'=>$request->status

        ]);

        return redirect()

            ->route('admin.florist-services.index')

            ->with('success','Service added successfully.');
    }

    public function edit(FloristService $floristService)
    {
        return view(

            'admin.florist-service.edit',

            compact('floristService')

        );
    }

    public function update(Request $request, FloristService $floristService)
    {
        $request->validate([

            'title'=>'required',

            'serial'=>'required|integer'

        ]);

        $filename=$floristService->image;

        if($request->hasFile('image')){

            if(

                $filename &&

                file_exists(

                    public_path('uploads/florist/'.$filename)

                )

            ){

                unlink(

                    public_path('uploads/florist/'.$filename)

                );

            }

            $filename=time().'.'.$request->image->extension();

            $request->image->move(

                public_path('uploads/florist'),

                $filename

            );

        }

        $floristService->update([

            'title'=>$request->title,

            'description'=>$request->description,

            'button_text'=>$request->button_text,

            'button_link'=>$request->button_link,

            'image'=>$filename,

            'serial'=>$request->serial,

            'status'=>$request->status

        ]);

        return redirect()

            ->route('admin.florist-services.index')

            ->with('success','Updated successfully.');
    }

    public function destroy(FloristService $floristService)
    {
        if(

            $floristService->image &&

            file_exists(

                public_path(

                    'uploads/florist/'.$floristService->image

                )

            )

        ){

            unlink(

                public_path(

                    'uploads/florist/'.$floristService->image

                )

            );

        }

        $floristService->delete();

        return back()->with(

            'success',

            'Deleted successfully.'

        );
    }
}