@extends('admin.layouts.app')

@section('title','Add Banquet')

@section('page-title','Add Banquet')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Banquet</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.banquets.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label class="form-label">Title</label>

                <input type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title') }}">

                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">Description</label>

                <textarea
                    name="description"
                    rows="5"
                    class="form-control">{{ old('description') }}</textarea>

                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">Image</label>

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
                    value="{{ old('serial',1) }}">

                @error('serial')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Save Banquet

            </button>

            <a href="{{ route('admin.banquets.index') }}"
                class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection