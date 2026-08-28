@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header">

            <h4>Edit Florist Service</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('admin.florist-services.update', $floristService->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">

                        Service Title

                    </label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $floristService->title) }}"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Current Image

                    </label>

                    <br>

                    @if($floristService->image)

                        <img src="{{ asset('uploads/florist/'.$floristService->image) }}"
                             width="180"
                             class="img-thumbnail mb-3">

                    @else

                        <p>No image uploaded.</p>

                    @endif

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Change Image

                    </label>

                    <input type="file"
                           name="image"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Button Text

                    </label>

                    <input type="text"
                           name="button_text"
                           class="form-control"
                           value="{{ old('button_text', $floristService->button_text) }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Button Link

                    </label>

                    <input type="text"
                           name="button_link"
                           class="form-control"
                           value="{{ old('button_link', $floristService->button_link) }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Serial

                    </label>

                    <input type="number"
                           name="serial"
                           class="form-control"
                           value="{{ old('serial', $floristService->serial) }}"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Status

                    </label>

                    <select name="status"
                            class="form-control">

                        <option value="1"
                            {{ $floristService->status ? 'selected' : '' }}>

                            Active

                        </option>

                        <option value="0"
                            {{ !$floristService->status ? 'selected' : '' }}>

                            Inactive

                        </option>

                    </select>

                </div>

                <div class="mb-4">

                    <label class="form-label">

                        Description

                    </label>

                    <textarea
                        name="description"
                        id="description"
                        rows="12"
                        class="form-control">{{ old('description', $floristService->description) }}</textarea>

                </div>

                <button type="submit"
                        class="btn btn-success">

                    Update Service

                </button>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>

ClassicEditor
    .create(document.querySelector('#description'))
    .catch(error => {

        console.error(error);

    });

</script>

@endsection