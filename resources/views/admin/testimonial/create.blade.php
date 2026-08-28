@extends('admin.layouts.app')

@section('title', 'Add Testimonial')

@section('page-title', 'Add Testimonial')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Testimonial</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.testimonials.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">Client Name</label>

                <input type="text"
                    name="client_name"
                    class="form-control"
                    value="{{ old('client_name') }}">

            </div>

            <div class="mb-3">

                <label class="form-label">Designation</label>

                <input type="text"
                    name="designation"
                    class="form-control"
                    value="{{ old('designation') }}">

            </div>

            <div class="mb-3">

                <label class="form-label">Review</label>

                <textarea
                    name="description"
                    rows="5"
                    class="form-control">{{ old('description') }}</textarea>

            </div>

            <div class="mb-3">

                <label class="form-label">Rating</label>

                <select name="rating" class="form-select">

                    <option value="5">5 Star</option>
                    <option value="4">4 Star</option>
                    <option value="3">3 Star</option>
                    <option value="2">2 Star</option>
                    <option value="1">1 Star</option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">Serial</label>

                <input type="number"
                    name="serial"
                    class="form-control"
                    value="1">

            </div>

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Save Testimonial

            </button>

            <a href="{{ route('admin.testimonials.index') }}"
                class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection