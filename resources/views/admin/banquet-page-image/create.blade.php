@extends('admin.layouts.app')

@section('title','Add Gallery Images')

@section('page-title','Add Gallery Images')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>{{ $banquetPage->title }} Gallery</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.banquet-pages.images.store',$banquetPage->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label>Images</label>

                <input type="file"
                       name="images[]"
                       multiple
                       accept="image/*"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Starting Serial</label>

                <input type="number"
                       name="serial"
                       value="1"
                       class="form-control">

            </div>

            <button class="btn btn-primary">

                Upload Images

            </button>

        </form>

    </div>

</div>

@endsection