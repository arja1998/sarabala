@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header">

            <h4>Add Florist Service</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('admin.florist-services.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">

                    <label class="form-label">

                        Service Title

                    </label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Main Image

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
                           value="Book Now"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Button Link

                    </label>

                    <input type="text"
                           name="button_link"
                           class="form-control"
                           placeholder="#">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Serial

                    </label>

                    <input type="number"
                           name="serial"
                           value="1"
                           class="form-control">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Status

                    </label>

                    <select name="status"
                            class="form-control">

                        <option value="1">

                            Active

                        </option>

                        <option value="0">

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
                        class="form-control"></textarea>

                </div>

                <button type="submit"
                        class="btn btn-success">

                    Save Service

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