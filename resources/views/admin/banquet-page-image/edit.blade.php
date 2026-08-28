@extends('admin.layouts.app')

@section('title','Edit Gallery Image')

@section('page-title','Edit Gallery Image')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>{{ $banquetPage->title }} Gallery</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.banquet-pages.images.update',[$banquetPage->id,$image->id]) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            @method('PUT')

            <div class="mb-3">

                <img src="{{ asset('uploads/banquet-pages/'.$image->image) }}"
                     width="180"
                     class="img-thumbnail">

            </div>

            <div class="mb-3">

                <label>Replace Image</label>

                <input type="file"
                       name="image"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label>Serial</label>

                <input type="number"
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