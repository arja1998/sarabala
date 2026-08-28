@extends('admin.layouts.app')

@section('title','Florist Page')

@section('page-title','Florist Page')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Florist Page Settings</h5>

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

        <form action="{{ route('admin.admin.florist-page.update') }}"
              method="POST">

            @csrf

            <div class="mb-3">

                <label>Banner Title</label>

                <input type="text"
                       name="banner_title"
                       class="form-control"
                       value="{{ old('banner_title',$page->banner_title) }}">

            </div>

            <div class="mb-3">

                <label>Banner Description</label>

                <textarea
                    name="banner_description"
                    id="banner_description"
                    rows="8"
                    class="form-control">{{ old('banner_description',$page->banner_description) }}</textarea>

            </div>

            <hr>

            <h5 class="mb-3">

                SEO Settings

            </h5>

            <div class="mb-3">

                <label>Meta Title</label>

                <input type="text"
                       name="meta_title"
                       class="form-control"
                       value="{{ old('meta_title',$page->meta_title) }}">

            </div>

            <div class="mb-3">

                <label>Meta Keywords</label>

                <textarea
                    name="meta_keywords"
                    rows="3"
                    class="form-control">{{ old('meta_keywords',$page->meta_keywords) }}</textarea>

            </div>

            <div class="mb-3">

                <label>Meta Description</label>

                <textarea
                    name="meta_description"
                    rows="4"
                    class="form-control">{{ old('meta_description',$page->meta_description) }}</textarea>

            </div>

            <div class="mb-3">

                <label>Schema Data</label>

                <textarea
                    name="schema_data"
                    id="schema_data">{{ old('schema_data',$page->schema_data) }}</textarea>

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select
                    name="status"
                    class="form-select">

                    <option value="1"
                        {{ $page->status ? 'selected' : '' }}>

                        Active

                    </option>

                    <option value="0"
                        {{ !$page->status ? 'selected' : '' }}>

                        Inactive

                    </option>

                </select>

            </div>

            <button type="submit"
                    class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Update Florist Page

            </button>

        </form>

    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>

ClassicEditor
.create(document.querySelector('#banner_description'),{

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