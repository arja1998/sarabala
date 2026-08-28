@extends('admin.layouts.app')

@section('title','Add Banquet')

@section('page-title','Add Banquet')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Banquet</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.banquet-pages.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                <div class="col-lg-8">

                    <div class="mb-3">

                        <label>Title</label>

                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control"
                               value="{{ old('title') }}">

                    </div>

                    <div class="mb-3">

                        <label>Slug</label>

                        <input type="text"
                               name="slug"
                               id="slug"
                               class="form-control"
                               readonly>

                    </div>

                    <div class="mb-3">

                        <label>Short Description</label>

                        <textarea name="short_description"
                                  rows="4"
                                  class="form-control">{{ old('short_description') }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label>Description</label>

                        <textarea name="description"
                                  id="description"
                                  rows="10"
                                  class="form-control">{{ old('description') }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label>Terms & Conditions</label>

                        <textarea name="terms_conditions"
                                  id="terms_conditions"
                                  rows="10"
                                  class="form-control">{{ old('terms_conditions') }}</textarea>

                    </div>

                </div>

                <div class="col-lg-4">

                    <div class="card">

                        <div class="card-header">

                            Publish

                        </div>

                        <div class="card-body">

                            <div class="mb-3">

                                <label>Featured Image</label>

                                <input type="file"
                                       name="featured_image"
                                       class="form-control">

                            </div>

                            <div class="mb-3">

                                <label>Status</label>

                                <select name="status"
                                        class="form-select">

                                    <option value="1">

                                        Active

                                    </option>

                                    <option value="0">

                                        Inactive

                                    </option>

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

                                <textarea name="meta_keywords"
                                          rows="3"
                                          class="form-control"></textarea>

                            </div>

                            <div class="mb-3">

                                <label>Meta Description</label>

                                <textarea name="meta_description"
                                          rows="4"
                                          class="form-control"></textarea>

                            </div>

                            <div class="mb-3">

                                <label>Schema Data</label>

                                <textarea name="schema_data"
                                          id="schema_data"></textarea>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <button class="btn btn-primary mt-3">

                <i class="bi bi-check-circle"></i>

                Save Banquet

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

class MyUploadAdapter{

    constructor(loader){

        this.loader=loader;

    }

    upload(){

        return this.loader.file.then(file=>new Promise((resolve,reject)=>{

            let data=new FormData();

            data.append('upload',file);

            data.append('_token','{{ csrf_token() }}');

            fetch('{{ route("admin.ckeditor.upload") }}',{

                method:'POST',

                body:data

            })

            .then(response=>response.json())

            .then(result=>{

                resolve({

                    default:result.url

                });

            })

            .catch(error=>{

                reject(error);

            });

        }));

    }

}

function MyUploadAdapterPlugin(editor){

    editor.plugins.get('FileRepository').createUploadAdapter=loader=>{

        return new MyUploadAdapter(loader);

    };

}

ClassicEditor.create(document.querySelector('#description'),{

    extraPlugins:[MyUploadAdapterPlugin]

});

ClassicEditor.create(document.querySelector('#terms_conditions'),{

    extraPlugins:[MyUploadAdapterPlugin]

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

        lineWrapping:true

    }

);

editor.setSize("100%",350);

</script>

@endpush