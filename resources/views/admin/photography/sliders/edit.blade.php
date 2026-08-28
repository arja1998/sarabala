@extends('admin.layouts.app')

@section('title','Edit Photography Slider')

@section('page-title','Edit Photography Slider')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit Photography Slider</h5>

    </div>

    @if ($errors->any())

    <div class="alert alert-danger">

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

    @endif

    <div class="card-body">

        <form action="{{ route('admin.photography.sliders.update',$slider->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-8">

                    <div class="mb-3">

                        <label class="form-label">Category</label>

                        <select name="photography_category_id"
                            class="form-select">

                            @foreach($categories as $category)

                            <option value="{{ $category->id }}"
                                {{ $slider->photography_category_id==$category->id ? 'selected' : '' }}>

                                {{ $category->title }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Title</label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ old('title',$slider->title) }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Subtitle</label>

                        <input
                            type="text"
                            name="subtitle"
                            class="form-control"
                            value="{{ old('subtitle',$slider->subtitle) }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Button Text</label>

                        <input
                            type="text"
                            name="button_text"
                            class="form-control"
                            value="{{ old('button_text',$slider->button_text) }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Button URL</label>

                        <input
                            type="text"
                            name="button_url"
                            class="form-control"
                            value="{{ old('button_url',$slider->button_url) }}">

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card">

                        <div class="card-header">

                            Slider Settings

                        </div>

                        <div class="card-body">

                            <div class="mb-3 text-center">

                                <label class="d-block mb-2">

                                    Current Image

                                </label>

                                @if($slider->image)

                                <img src="{{ asset($slider->image) }}"
                                    class="img-fluid rounded border mb-3"
                                    style="max-height:220px;">

                                @endif

                            </div>

                            <div class="mb-3">

                                <label>Change Image</label>

                                <input
                                    type="file"
                                    name="image"
                                    class="form-control">

                            </div>

                            <div class="mb-3">

                                <label>Status</label>

                                <select
                                    name="status"
                                    class="form-select">

                                    <option value="1"
                                        {{ $slider->status ? 'selected' : '' }}>

                                        Active

                                    </option>

                                    <option value="0"
                                        {{ !$slider->status ? 'selected' : '' }}>

                                        Inactive

                                    </option>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label>Sort Order</label>

                                <input
                                    type="number"
                                    name="sort_order"
                                    class="form-control"
                                    value="{{ old('sort_order',$slider->sort_order) }}">

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <button
                type="submit"
                class="btn btn-success mt-3">

                <i class="fas fa-save"></i>

                Update Slider

            </button>

        </form>

    </div>

</div>

@endsection