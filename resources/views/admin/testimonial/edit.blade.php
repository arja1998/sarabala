@extends('admin.layouts.app')

@section('title', 'Edit Testimonial')

@section('page-title', 'Edit Testimonial')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit Testimonial</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.testimonials.update',$testimonial->id) }}" method="POST">

            @csrf

            @method('PUT')

            <div class="mb-3">

                <label class="form-label">Client Name</label>

                <input type="text"
                    name="client_name"
                    class="form-control"
                    value="{{ old('client_name',$testimonial->client_name) }}">

            </div>

            <div class="mb-3">

                <label class="form-label">Designation</label>

                <input type="text"
                    name="designation"
                    class="form-control"
                    value="{{ old('designation',$testimonial->designation) }}">

            </div>

            <div class="mb-3">

                <label class="form-label">Review</label>

                <textarea
                    name="description"
                    rows="5"
                    class="form-control">{{ old('description',$testimonial->description) }}</textarea>

            </div>

            <div class="mb-3">

                <label class="form-label">Rating</label>

                <select name="rating" class="form-select">

                    @for($i=5;$i>=1;$i--)

                        <option value="{{ $i }}" {{ $testimonial->rating == $i ? 'selected' : '' }}>

                            {{ $i }} Star

                        </option>

                    @endfor

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">Serial</label>

                <input type="number"
                    name="serial"
                    class="form-control"
                    value="{{ old('serial',$testimonial->serial) }}">

            </div>

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Update Testimonial

            </button>

            <a href="{{ route('admin.testimonials.index') }}"
                class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection