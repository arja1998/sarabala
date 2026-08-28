@extends('admin.layouts.app')

@section('title','Edit Banquet')

@section('page-title','Edit Banquet')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit Banquet</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.banquets.update',$banquet->id) }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            @method('PUT')

            <div class="mb-3">

                <label class="form-label">Title</label>

                <input type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title',$banquet->title) }}">

                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">Description</label>

                <textarea
                    name="description"
                    rows="5"
                    class="form-control">{{ old('description',$banquet->description) }}</textarea>

                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">Current Image</label>

                <br>

                <img src="{{ asset($banquet->image) }}"
                    width="180"
                    class="img-thumbnail">

            </div>

            <div class="mb-3">

                <label class="form-label">Change Image</label>

                <input type="file"
                    name="image"
                    class="form-control">

                @error('image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">Serial</label>

                <input type="number"
                    name="serial"
                    class="form-control"
                    value="{{ old('serial',$banquet->serial) }}">

                @error('serial')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Update Banquet

            </button>

            <a href="{{ route('admin.banquets.index') }}"
                class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection