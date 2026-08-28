@extends('admin.layouts.app')

@section('title', 'Add Testimonial Section')

@section('page-title', 'Add Testimonial Section')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Testimonial Section</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.testimonial-sections.store') }}" method="POST">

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

                <label class="form-label">Review Text</label>

                <input type="text"
                    name="review_text"
                    class="form-control"
                    value="{{ old('review_text') }}">

            </div>

            <button type="submit"
                class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Save

            </button>

            <a href="{{ route('admin.testimonial-sections.index') }}"
                class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection