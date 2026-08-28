
@extends('admin.layouts.app')

@section('title','Edit Image')

@section('page-title','Edit Image')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>{{ $service->title }} - Edit Image</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.services.images.update',[$service->id,$image->id]) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            @method('PUT')

            <div class="mb-3">

                <label>Current Image</label>

                <br>

                <img src="{{ asset('uploads/services/'.$image->image) }}"
                    width="150"
                    class="rounded">

            </div>

            <div class="mb-3">

                <label>Replace Image</label>

                <input
                    type="file"
                    name="image"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Serial</label>

                <input
                    type="number"
                    name="serial"
                    value="{{ $image->serial }}"
                    class="form-control">

            </div>

            <button class="btn btn-primary">

                Update Image

            </button>

        </form>

    </div>

</div>

@endsection