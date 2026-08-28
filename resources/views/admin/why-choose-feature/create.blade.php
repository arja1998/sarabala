@extends('admin.layouts.app')

@section('title', 'Add Feature')

@section('page-title', 'Add Feature')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Why Choose Feature</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.why-choose-features.store') }}"
            method="POST">

            @csrf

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

                <label class="form-label">Serial</label>

                <input type="number"
                    name="serial"
                    class="form-control"
                    value="{{ old('serial',1) }}">

            </div>

            <button type="submit"
                class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Save Feature

            </button>

            <a href="{{ route('admin.why-choose-features.index') }}"
                class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection