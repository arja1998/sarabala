@extends('admin.layouts.app')

@section('title','Add Image')

@section('page-title','Add Image')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>{{ $service->title }} - Add Image</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.services.images.store',$service->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

<div class="mb-3">

    <label>Images</label>

    <input
        type="file"
        name="images[]"
        class="form-control"
        multiple
        accept="image/*">

    <small class="text-muted">
        You can select multiple images.
    </small>

</div>

            <div class="mb-3">

                <label>Serial</label>

                <input
                    type="number"
                    name="serial"
                    value="1"
                    class="form-control">

            </div>

            <button class="btn btn-primary">

                Upload Image

            </button>

        </form>

    </div>

</div>

@endsection