@extends('admin.layouts.app')

@section('title','Edit Photography Category')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold">Edit Photography Category</h3>
            <p class="text-muted mb-0">
                Update photography category information and SEO settings.
            </p>
        </div>

        <a href="{{ route('admin.photography.categories.index') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left me-1"></i>

            Back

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

    <form action="{{ route('admin.photography.categories.update',$category->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="card shadow-sm border-0">

            <div class="card-header">

                <h5 class="mb-0">

                    Category Information

                </h5>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Category Name <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ old('title',$category->title) }}">

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Hero Title <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="hero_title"
                            class="form-control"
                            value="{{ old('hero_title',$category->hero_title) }}">

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Hero Description

                    </label>

                    <textarea
                        name="hero_description"
                        id="hero_description"
                        rows="8"
                        class="form-control">{{ old('hero_description',$category->hero_description) }}</textarea>

                </div>

            </div>

        </div>

        <div class="card shadow-sm border-0 mt-4">

            <div class="card-header">

                <h5 class="mb-0">

                    SEO Settings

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
                        value="{{ old('meta_title',$category->meta_title) }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Meta Description

                    </label>

                    <textarea
                        name="meta_description"
                        rows="4"
                        class="form-control">{{ old('meta_description',$category->meta_description) }}</textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Meta Keywords

                    </label>

                    <textarea
                        name="meta_keywords"
                        rows="3"
                        class="form-control">{{ old('meta_keywords',$category->meta_keywords) }}</textarea>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Schema Data

                    </label>

                    <textarea
                        name="schema_data"
                        id="schema_data"
                        rows="10"
                        class="form-control">{{ old('schema_data',$category->schema_data) }}</textarea>

                </div>

            </div>

        </div>

        <div class="card shadow-sm border-0 mt-4">

            <div class="card-header">

                <h5 class="mb-0">

                    Settings

                </h5>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-3">

                        <label class="form-label">

                            Sort Order

                        </label>

                        <input
                            type="number"
                            name="sort_order"
                            value="{{ old('sort_order',$category->sort_order) }}"
                            class="form-control">

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">

                            Status

                        </label>

                        <select
                            name="status"
                            class="form-select">

                            <option value="1" {{ $category->status ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="0" {{ !$category->status ? 'selected' : '' }}>
                                Inactive
                            </option>

                        </select>

                    </div>

                </div>

            </div>

        </div>

        <div class="mt-4">

            <button class="btn btn-success px-4">

                <i class="fas fa-save me-1"></i>

                Update Category

            </button>

        </div>

    </form>

</div>

@endsection

@push('scripts')

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
ClassicEditor.create(document.querySelector('#hero_description'),{
    ckfinder:{
        uploadUrl:"{{ route('admin.ckeditor.upload') }}?_token={{ csrf_token() }}"
    }
});
</script>

<script>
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