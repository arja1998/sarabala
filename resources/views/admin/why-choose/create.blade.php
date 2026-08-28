@extends('admin.layouts.app')

@section('title', 'Add Why Choose')

@section('page-title', 'Add Why Choose')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Why Choose</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.why-chooses.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label class="form-label">Badge</label>

                <input type="text"
                    name="badge"
                    class="form-control"
                    value="{{ old('badge') }}">

            </div>

            <div class="mb-3">

                <label class="form-label">Title</label>

                <input type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title') }}">

            </div>

            <div class="mb-3">

                <label class="form-label">Description</label>

                <textarea
                    name="description"
                    rows="5"
                    class="form-control">{{ old('description') }}</textarea>

            </div>

            <div class="mb-3">

                <label class="form-label">Image</label>

                <input type="file"
                    name="image"
                    class="form-control">

            </div>

            <button type="submit"
                class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Save

            </button>

            <a href="{{ route('admin.why-chooses.index') }}"
                class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection