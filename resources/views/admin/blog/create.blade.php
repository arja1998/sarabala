@extends('admin.layouts.app')

@section('title','Add Blog')

@section('page-title','Add Blog')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Blog</h5>

    </div>

    @if ($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach ($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

    <div class="card-body">

        <form action="{{ route('admin.blogs.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="row">

                <div class="col-md-8">

                    <div class="mb-3">

                        <label class="form-label">Title</label>

                        <input type="text"
                            name="title"
                            id="title"
                            class="form-control"
                            value="{{ old('title') }}">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Slug</label>

                        <input type="text"
                            id="slug"
                            class="form-control"
                            readonly>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Short Description</label>

                        <textarea
                            name="short_description"
                            rows="4"
                            class="form-control">{{ old('short_description') }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Description</label>

                        <textarea
                            name="description"
                            id="description"
                            rows="10"
                            class="form-control">{{ old('description') }}
                        </textarea>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card">

                        <div class="card-header">

                            Publish

                        </div>

                        <div class="card-body">

                            <div class="mb-3">

                                <label>Featured Image</label>

                                <input type="file"
                                    name="image"
                                    class="form-control">

                            </div>

                            <div class="mb-3">

                                <label>Author</label>

                                <input type="text"
                                    name="author"
                                    class="form-control"
                                    value="Admin">

                            </div>

                            <div class="mb-3">

                                <label>Publish Date</label>

                                <input type="date"
                                    name="publish_date"
                                    class="form-control"
                                    value="{{ date('Y-m-d') }}">

                            </div>

                            <div class="mb-3">

                                <label>Status</label>

                                <select name="status"
                                    class="form-select">

                                    <option value="1">Active</option>

                                    <option value="0">Inactive</option>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label>Serial</label>

                                <input type="number"
                                    name="serial"
                                    class="form-control"
                                    value="1">

                            </div>

                        </div>

                    </div>

                    <div class="card mt-3">

                        <div class="card-header">

                            SEO Settings

                        </div>

                        <div class="card-body">

                            <div class="mb-3">

                                <label>Meta Title</label>

                                <input type="text"
                                    name="meta_title"
                                    class="form-control">

                            </div>

                            <div class="mb-3">

                                <label>Meta Keywords</label>

                                <textarea
                                    name="meta_keywords"
                                    rows="3"
                                    class="form-control"></textarea>

                            </div>

                            <div class="mb-3">

                                <label>Meta Description</label>

                                <textarea
                                    name="meta_description"
                                    rows="4"
                                    class="form-control"></textarea>

                            </div>

                            <div class="mb-3">

                                <label>Schema Data</label>

                        <textarea
                                    name="schema_data"
                                    id="schema_data">{{ old('schema_data', isset($blog) ? $blog->schema_data : '') }}
                        </textarea>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <button type="submit"
                class="btn btn-primary mt-3">

                <i class="bi bi-check-circle"></i>

                Save Blog

            </button>

        </form>

    </div>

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

editor.setSize("100%", 350);

</script>

@endpush