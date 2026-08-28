@extends('admin.layouts.app')

@section('title','Add Catering Category')

@section('page-title','Add Catering Category')

@section('content')

<div class="card card-dark">

    <div class="card-header">
        <h5>Add Catering Category</h5>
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

        <form action="{{ route('admin.category.store') }}"
              method="POST">

            @csrf

            <div class="row">

                <div class="col-md-8">

                    <div class="mb-3">

                        <label>Category Title</label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            class="form-control"
                            value="{{ old('title') }}"
                            required>

                    </div>

                    <div class="mb-3">

                        <label>Slug</label>

                        <input
                            type="text"
                            name="slug"
                            id="slug"
                            class="form-control"
                            value="{{ old('slug') }}">

                        <small class="text-muted">
                            Leave blank to generate automatically.
                        </small>

                    </div>

                    <div class="mb-3">

                        <label>Hero Title</label>

                        <input
                            type="text"
                            name="hero_title"
                            class="form-control"
                            value="{{ old('hero_title') }}">

                    </div>

                    <div class="mb-3">

                        <label>Hero Description</label>

                        <textarea
                            name="hero_description"
                            id="hero_description"
                            class="form-control">{{ old('hero_description') }}</textarea>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card">

                        <div class="card-header">

                            Settings

                        </div>

                        <div class="card-body">

                            <div class="mb-3">

                                <label>Sort Order</label>

                                <input
                                    type="number"
                                    name="sort_order"
                                    class="form-control"
                                    value="{{ old('sort_order',0) }}">

                            </div>

                            <div class="mb-3">

                                <label>Status</label>

                                <select
                                    name="status"
                                    class="form-select">

                                    <option value="1" selected>
                                        Active
                                    </option>

                                    <option value="0">
                                        Inactive
                                    </option>

                                </select>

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

                                <input
                                    type="text"
                                    name="meta_title"
                                    class="form-control"
                                    value="{{ old('meta_title') }}">

                            </div>

                            <div class="mb-3">

                                <label>Meta Keywords</label>

                                <textarea
                                    name="meta_keywords"
                                    rows="3"
                                    class="form-control">{{ old('meta_keywords') }}</textarea>

                            </div>

                            <div class="mb-3">

                                <label>Meta Description</label>

                                <textarea
                                    name="meta_description"
                                    rows="4"
                                    class="form-control">{{ old('meta_description') }}</textarea>

                            </div>

                            <div class="mb-3">

                                <label>Schema Data</label>

                                <textarea
                                    name="schema_data"
                                    id="schema_data">{{ old('schema_data') }}</textarea>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <button
                type="submit"
                class="btn btn-primary mt-3">

                <i class="fas fa-save"></i>

                Save Category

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
.create(document.querySelector('#hero_description'),{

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
        mode:{
            name:"javascript",
            json:true
        },
        theme:"material-darker",
        lineNumbers:true,
        matchBrackets:true,
        autoCloseBrackets:true,
        indentUnit:4,
        tabSize:4,
        lineWrapping:true
    }
);

editor.setSize("100%",350);

</script>

@endpush