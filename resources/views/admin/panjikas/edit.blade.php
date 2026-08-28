@extends('admin.layouts.app')

@section('title','Edit Panjika')

@section('page-title','Edit Panjika')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit Panjika</h5>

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

        <form action="{{ route('admin.panjikas.update',$panjika->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row">

                <div class="col-md-8">

                    <div class="mb-3">

                        <label>Title</label>

                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control"
                               value="{{ old('title',$panjika->title) }}">

                    </div>

                    <div class="mb-3">

                        <label>Slug</label>

                        <input type="text"
                               id="slug"
                               class="form-control"
                               value="{{ $panjika->slug }}"
                               readonly>

                    </div>

                    <div class="mb-3">

                        <label>Banner Title</label>

                        <input type="text"
                               name="banner_title"
                               class="form-control"
                               value="{{ old('banner_title',$panjika->banner_title) }}">

                    </div>

                    <div class="mb-3">

                        <label>Banner Description</label>

                        <textarea
                            name="banner_description"
                            id="description"
                            rows="10"
                            class="form-control">{{ old('banner_description',$panjika->banner_description) }}</textarea>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="card">

                        <div class="card-header">

                            Settings

                        </div>

                        <div class="card-body">

                            <div class="mb-3">

                                <label>Featured Image</label>

                                <input type="file"
                                       name="featured_image"
                                       class="form-control">

                            </div>

                            @if($panjika->featured_image)

                            <div class="mb-3">

                                <img src="{{ asset('uploads/panjika/'.$panjika->featured_image) }}"
                                     class="img-fluid rounded border">

                            </div>

                            @endif

                            <div class="mb-3">

                                <label>Status</label>

                                <select name="status" class="form-select">

                                    <option value="1" {{ $panjika->status ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0" {{ !$panjika->status ? 'selected' : '' }}>
                                        Inactive
                                    </option>

                                </select>

                            </div>

                            <div class="mb-3">

                                <label>Serial</label>

                                <input type="number"
                                       name="serial"
                                       class="form-control"
                                       value="{{ old('serial',$panjika->serial) }}">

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
                                       class="form-control"
                                       value="{{ old('meta_title',$panjika->meta_title) }}">

                            </div>

                            <div class="mb-3">

                                <label>Meta Keywords</label>

                                <textarea
                                    name="meta_keywords"
                                    rows="3"
                                    class="form-control">{{ old('meta_keywords',$panjika->meta_keywords) }}</textarea>

                            </div>

                            <div class="mb-3">

                                <label>Meta Description</label>

                                <textarea
                                    name="meta_description"
                                    rows="4"
                                    class="form-control">{{ old('meta_description',$panjika->meta_description) }}</textarea>

                            </div>

                            <div class="mb-3">

                                <label>Schema Data</label>

                                <textarea
                                    name="schema_data"
                                    id="schema_data">{{ old('schema_data',$panjika->schema_data) }}</textarea>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <button type="submit"
                    class="btn btn-primary mt-3">

                <i class="bi bi-check-circle"></i>

                Update Panjika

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

editor.setSize("100%",350);

</script>

@endpush