@extends('admin.layouts.app')

@section('title','Add Service')

@section('page-title','Add Service')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Service</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.services.store') }}"
            method="POST">

            @csrf

            <div class="mb-3">

                <label>Title</label>

                <input
                    type="text"
                    name="title"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Description</label>

<textarea
    name="description"
    id="description"
    rows="8"
    class="form-control">
</textarea>

            </div>

            <div class="mb-3">

                <label>Button Text</label>

                <input
                    type="text"
                    name="button_text"
                    value="Book Now"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Button Link</label>

                <input
                    type="text"
                    name="button_link"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Serial</label>

                <input
                    type="number"
                    name="serial"
                    value="1"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select
                    name="status"
                    class="form-select">

                    <option value="1">

                        Active

                    </option>

                    <option value="0">

                        Inactive

                    </option>

                </select>

            </div>

            <button class="btn btn-primary">

                Save

            </button>

        </form>

    </div>

</div>
@push('scripts')

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>

class MyUploadAdapter {

    constructor(loader) {
        this.loader = loader;
    }

    upload() {

        return this.loader.file.then(file =>

            new Promise((resolve, reject) => {

                let data = new FormData();

                data.append('upload', file);

                data.append('_token', '{{ csrf_token() }}');

                fetch('{{ route("admin.ckeditor.upload") }}', {

                    method: 'POST',

                    body: data

                })

                .then(response => response.json())

                .then(result => {

                    resolve({
                        default: result.url
                    });

                })

                .catch(error => {

                    reject(error);

                });

            })

        );

    }

}

function MyUploadAdapterPlugin(editor) {

    editor.plugins
        .get('FileRepository')
        .createUploadAdapter = loader => {

            return new MyUploadAdapter(loader);

        };

}

ClassicEditor
    .create(document.querySelector('#description'), {

        extraPlugins: [MyUploadAdapterPlugin]

    })
    .catch(error => {

        console.error(error);

    });

</script>

@endpush

@endsection