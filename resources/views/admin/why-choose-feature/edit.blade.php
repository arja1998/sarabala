@extends('admin.layouts.app')

@section('title', 'Edit Feature')

@section('page-title', 'Edit Feature')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit Why Choose Feature</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.why-choose-features.update',$whyChooseFeature->id) }}"
            method="POST">

            @csrf

            @method('PUT')

            <div class="mb-3">

                <label class="form-label">Title</label>

                <input type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title',$whyChooseFeature->title) }}">

            </div>

            <div class="mb-3">

                <label class="form-label">Description</label>

                <textarea
                    name="description"
                    rows="5"
                    class="form-control">{{ old('description',$whyChooseFeature->description) }}</textarea>

            </div>

            <div class="mb-3">

                <label class="form-label">Serial</label>

                <input type="number"
                    name="serial"
                    class="form-control"
                    value="{{ old('serial',$whyChooseFeature->serial) }}">

            </div>

            <button type="submit"
                class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Update Feature

            </button>

            <a href="{{ route('admin.why-choose-features.index') }}"
                class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection