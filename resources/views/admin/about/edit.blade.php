@extends('admin.layouts.app')

@section('title', 'Edit About')

@section('page-title', 'Edit About')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit About</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.abouts.update', $about->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">Badge</label>

                <input type="text"
                    name="badge"
                    class="form-control"
                    value="{{ old('badge', $about->badge) }}">

                @error('badge')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">Title</label>

                <input type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title', $about->title) }}">

                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">Description</label>

                <textarea
                    name="description"
                    rows="6"
                    class="form-control">{{ old('description', $about->description) }}</textarea>

                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">Button Text</label>

                <input type="text"
                    name="button_text"
                    class="form-control"
                    value="{{ old('button_text', $about->button_text) }}">

                @error('button_text')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">Button Link</label>

                <input type="text"
                    name="button_link"
                    class="form-control"
                    value="{{ old('button_link', $about->button_link) }}">

                @error('button_link')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

            </div>

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Update About

            </button>

            <a href="{{ route('admin.abouts.index') }}" class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection