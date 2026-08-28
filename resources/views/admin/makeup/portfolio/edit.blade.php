@extends('admin.layouts.app')

@section('title', 'Edit Makeup Portfolio Image')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4 class="mb-0">Edit Makeup Portfolio Image</h4>

            <a href="{{ route('admin.makeup-portfolios.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>

        </div>

        <div class="card-body">

            @if ($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('admin.makeup-portfolios.update',$portfolio->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-4">

                    <label class="form-label fw-bold">

                        Current Portfolio Image

                    </label>

                    <div>

                        <img
                            src="{{ asset('uploads/makeup/portfolio/'.$portfolio->image) }}"
                            id="preview"
                            class="img-fluid rounded border shadow"
                            style="max-height:350px;object-fit:cover;">

                    </div>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-bold">

                        Change Image

                    </label>

                    <input
                        type="file"
                        name="image"
                        class="form-control"
                        accept="image/*"
                        onchange="previewImage(event)">

                    <small class="text-muted">
                        Leave this field blank if you don't want to change the image.
                    </small>

                </div>

                <div class="mb-4">

                    <label class="form-label fw-bold">

                        Sort Order

                    </label>

                    <input
                        type="number"
                        name="sort_order"
                        class="form-control"
                        value="{{ old('sort_order',$portfolio->sort_order) }}">

                </div>

                <button class="btn btn-primary">

                    <i class="fas fa-save"></i>

                    Update Portfolio Image

                </button>

            </form>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>

function previewImage(event)
{
    const preview = document.getElementById('preview');

    preview.src = URL.createObjectURL(event.target.files[0]);
}

</script>

@endpush