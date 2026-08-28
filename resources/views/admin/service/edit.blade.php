
@extends('admin.layouts.app')

@section('title','Edit Service')

@section('page-title','Edit Service')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit Service</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.services.update',$service->id) }}"
            method="POST">

            @csrf

            @method('PUT')

            <div class="mb-3">

                <label>Title</label>

                <input
                    type="text"
                    name="title"
                    value="{{ $service->title }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Description</label>
<textarea
    name="description"
    id="description"
    rows="8"
    class="form-control">{{ $service->description }}
</textarea>

            </div>

            <div class="mb-3">

                <label>Button Text</label>

                <input
                    type="text"
                    name="button_text"
                    value="{{ $service->button_text }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Button Link</label>

                <input
                    type="text"
                    name="button_link"
                    value="{{ $service->button_link }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Serial</label>

                <input
                    type="number"
                    name="serial"
                    value="{{ $service->serial }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select
                    name="status"
                    class="form-select">

                    <option value="1" {{ $service->status ? 'selected' : '' }}>

                        Active

                    </option>

                    <option value="0" {{ !$service->status ? 'selected' : '' }}>

                        Inactive

                    </option>

                </select>

            </div>

            <button class="btn btn-primary">

                Update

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