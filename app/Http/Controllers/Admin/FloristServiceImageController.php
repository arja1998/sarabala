<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FloristService;
use App\Models\FloristServiceImage;
use Illuminate\Http\Request;

class FloristServiceImageController extends Controller
{
    /**
     * Display all images.
     */
    public function index(FloristService $service)
    {
        $images = $service->images()
            ->orderBy('serial')
            ->get();

        return view(
            'admin.florist-image.index',
            compact(
                'service',
                'images'
            )
        );
    }

    /**
     * Upload form.
     */
    public function create(FloristService $service)
    {
        return view(
            'admin.florist-image.create',
            compact('service')
        );
    }

    /**
     * Store multiple images.
     */
    public function store(Request $request, FloristService $service)
    {
        $request->validate([

            'images' => 'required',

            'images.*' => 'image|mimes:jpg,jpeg,png,webp',

            'serial' => 'required|integer'

        ]);

        foreach($request->file('images') as $file){

            $filename = time().'_'.uniqid().'.'.$file->extension();

            $file->move(
                public_path('uploads/florist'),
                $filename
            );

            FloristServiceImage::create([

                'florist_service_id' => $service->id,

                'image' => $filename,

                'serial' => $request->serial,

                'status' => 1

            ]);

        }

        return redirect()
            ->route(
                'admin.admin.florist.images.index',
                $service->id
            )
            ->with(
                'success',
                'Images uploaded successfully.'
            );
    }

    /**
     * Edit image.
     */
    public function edit(FloristService $service, FloristServiceImage $image)
    {
        return view(
            'admin.florist-image.edit',
            compact(
                'service',
                'image'
            )
        );
    }

    /**
     * Update image.
     */
    public function update(
        Request $request,
        FloristService $service,
        FloristServiceImage $image
    )
    {
        $request->validate([

            'serial'=>'required|integer'

        ]);

        $filename = $image->image;

        if($request->hasFile('image')){

            if(file_exists(public_path('uploads/florist/'.$filename))){

                unlink(public_path('uploads/florist/'.$filename));

            }

            $filename=time().'.'.$request->image->extension();

            $request->image->move(

                public_path('uploads/florist'),

                $filename

            );

        }

        $image->update([

            'image'=>$filename,

            'serial'=>$request->serial,

            'status'=>$request->status

        ]);

        return redirect()

            ->route(
                'admin.admin.florist.images.index',
                $service->id
            )

            ->with(
                'success',
                'Image updated successfully.'
            );
    }

    /**
     * Delete image.
     */
    public function destroy(
        FloristService $service,
        FloristServiceImage $image
    )
    {
        if(file_exists(public_path('uploads/florist/'.$image->image))){

            unlink(public_path('uploads/florist/'.$image->image));

        }

        $image->delete();

        return redirect()

            ->route(
                'admin.admin.florist.images.index',
                $service->id
            )

            ->with(
                'success',
                'Image deleted successfully.'
            );
    }
}