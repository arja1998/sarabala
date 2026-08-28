@extends('admin.layouts.app')

@section('title','Add Photography Slider')

@section('page-title','Add Photography Slider')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Photography Slider</h5>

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

        <form action="{{ route('admin.photography.sliders.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="row">

                <div class="col-md-8">

                    <div class="mb-3">

                        <label class="form-label">Category</label>

                        <select name="photography_category_id"
                            class="form-select">

                            <option value="">Select Category</option>

                            @foreach($categories as $category)

                            <option value="{{ $category->id }}">

                                {{ $category->title }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Title</label>

                        <input type="text"
                            name="title"
                            class="form-control"
                            value="{{ old('title') }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Subtitle</label>

                        <input type="text"
                            name="subtitle"
                            class="form-control"
                            value="{{ old('subtitle') }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Button Text</label>

                        <input type="text"
                            name="button_text"
                            class="form-control"
                            value="{{ old('button_text') }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Button URL</label>

                        <input type="text"
                            name="button_url"
                            class="form-control"
                            value="{{ old('button_url') }}">

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card">

                        <div class="card-header">

                            Slider Settings

                        </div>

                        <div class="card-body">

                            <div class="mb-3">

                                <label>Slider Image</label>

                                <input type="file"
                                    name="image"
                                    class="form-control">

                            </div>

                            <div class="mb-3">

                                <label>Status</label>

                                <select name="status"
                                    class="form-select">

                                    <option value="1">

                                        Active

                                    </option>

                                    <option value="0">

                                        Inactive

                                    </option>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label>Sort Order</label>

                                <input type="number"
                                    name="sort_order"
                                    class="form-control"
                                    value="0">

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <button
                type="submit"
                class="btn btn-primary mt-3">

                <i class="fas fa-save"></i>

                Save Slider

            </button>

        </form>

    </div>

</div>

@endsection