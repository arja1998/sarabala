@extends('admin.layouts.app')

@section('title', 'Add Hero Slider')

@section('page-title', 'Add Hero Slider')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Hero Slider</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.hero-sliders.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label>Title</label>

                <input type="text"
                    name="title"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Description</label>

                <textarea
                    name="description"
                    rows="5"
                    class="form-control"></textarea>

            </div>

            <div class="mb-3">

                <label>Image</label>

                <input type="file"
                    name="image"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Serial</label>

                <input type="number"
                    name="serial"
                    class="form-control"
                    value="1">

            </div>

            <button class="btn btn-primary">

                Save Slider

            </button>

        </form>

    </div>

</div>

@endsection