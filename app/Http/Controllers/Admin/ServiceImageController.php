<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceImage;
use Illuminate\Http\Request;

class ServiceImageController extends Controller
{
    /**
     * Display all images for a service.
     */
    public function index(Service $service)
    {
        $images = $service->images()
            ->orderBy('serial')
            ->get();

        return view('admin.service-image.index', compact(
            'service',
            'images'
        ));
    }

    /**
     * Show upload form.
     */
    public function create(Service $service)
    {
        return view('admin.service-image.create', compact(
            'service'
        ));
    }

    /**
     * Store images.
     */
    public function store(Request $request, Service $service)
    {
        $request->validate([

            'images' => 'required',

            'images.*' => 'image|mimes:jpg,jpeg,png,webp',

            'serial' => 'required|integer',

        ]);

        $serial = $request->serial;

        foreach ($request->file('images') as $file) {

            $filename = time().'_'.uniqid().'.'.$file->extension();

            $file->move(
                public_path('uploads/services'),
                $filename
            );

            ServiceImage::create([

                'service_id' => $service->id,

                'image' => $filename,

                'serial' => $serial++

            ]);
        }

        return redirect()
            ->route('admin.services.images.index', $service->id)
            ->with('success', 'Images uploaded successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(Service $service, ServiceImage $image)
    {
        return view('admin.service-image.edit', compact(
            'service',
            'image'
        ));
    }

    /**
     * Update image.
     */
    public function update(Request $request, Service $service, ServiceImage $image)
    {
        $request->validate([

            'serial' => 'required|integer',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp'

        ]);

        $filename = $image->image;

        if ($request->hasFile('image')) {

            if (file_exists(public_path('uploads/services/'.$filename))) {

                unlink(public_path('uploads/services/'.$filename));

            }

            $filename = time().'_'.uniqid().'.'.$request->image->extension();

            $request->image->move(
                public_path('uploads/services'),
                $filename
            );
        }

        $image->update([

            'image' => $filename,

            'serial' => $request->serial

        ]);

        return redirect()
            ->route('admin.services.images.index', $service->id)
            ->with('success', 'Image updated successfully.');
    }

    /**
     * Delete image.
     */
    public function destroy(Service $service, ServiceImage $image)
    {
        if (file_exists(public_path('uploads/services/'.$image->image))) {

            unlink(public_path('uploads/services/'.$image->image));

        }

        $image->delete();

        return redirect()
            ->route('admin.services.images.index', $service->id)
            ->with('success', 'Image deleted successfully.');
    }
}