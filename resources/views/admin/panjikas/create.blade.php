@extends('admin.layouts.app')

@section('title', 'Add Panjika')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3>Add Panjika</h3>

        <a href="{{ route('admin.panjikas.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>

    </div>

    @if ($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form
        action="{{ route('admin.panjikas.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="card">

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Title</label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ old('title') }}"
                            required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">Banner Title</label>

                        <input
                            type="text"
                            name="banner_title"
                            class="form-control"
                            value="{{ old('banner_title') }}"
                            required>

                    </div>

                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Banner Description
                        </label>

                        <textarea
                            name="banner_description"
                            id="description"
                            rows="8"
                            class="form-control">{{ old('banner_description') }}</textarea>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Featured Image
                        </label>

                        <input
                            type="file"
                            name="featured_image"
                            class="form-control">

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Serial
                        </label>

                        <input
                            type="number"
                            name="serial"
                            class="form-control"
                            value="{{ old('serial',1) }}">

                    </div>

                    <div class="col-md-3 mb-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-control">

                            <option value="1">
                                Active
                            </option>

                            <option value="0">
                                Inactive
                            </option>

                        </select>

                    </div>

                </div>

            </div>

        </div>

        <div class="card mt-4">

            <div class="card-header">

                <h5 class="mb-0">
                    SEO Information
                </h5>

            </div>

            <div class="card-body">

                <div class="mb-3">

                    <label class="form-label">
                        Meta Title
                    </label>

                    <input
                        type="text"
                        name="meta_title"
                        class="form-control"
                        value="{{ old('meta_title') }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Meta Description
                    </label>

                    <textarea
                        name="meta_description"
                        rows="4"
                        class="form-control">{{ old('meta_description') }}</textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Meta Keywords
                    </label>

                    <textarea
                        name="meta_keywords"
                        rows="3"
                        class="form-control">{{ old('meta_keywords') }}</textarea>

                </div>

            </div>

        </div>

        <div class="card mt-4">

            <div class="card-header">

                <h5 class="mb-0">

                    Schema Data

                </h5>

            </div>

            <div class="card-body">

                <textarea
                    name="schema_data"
                    id="schema_data"
                    rows="15"
                    class="form-control">{{ old('schema_data') }}</textarea>

            </div>

        </div>

        <div class="mt-4">

            <button
                class="btn btn-success">

                <i class="fas fa-save"></i>

                Save Panjika

            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')

<script>

document.getElementById('title').addEventListener('keyup',function(){

    let slug=this.value
        .toLowerCase()
        .replace(/[^a-z0-9]+/g,'-')
        .replace(/(^-|-$)/g,'');

    document.getElementById('slug').value=slug;

});

</script>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>

ClassicEditor
.create(document.querySelector('#description'),{

    ckfinder:{
        uploadUrl:"{{ route('admin.ckeditor.upload') }}?_token={{ csrf_token() }}"
    }

})
.then(editor=>{

    console.log(editor);

})
.catch(error=>{

    console.error(error);

});

var editor = CodeMirror.fromTextArea(
    document.getElementById('schema_data'),
    {
        mode: {
            name: "javascript",
            json: true
        },
        theme: "material-darker",
        lineNumbers: true,
        matchBrackets: true,
        autoCloseBrackets: true,
        indentUnit: 4,
        tabSize: 4,
        lineWrapping: true
    }
);

editor.setSize("100%",350);

</script>

@endpush