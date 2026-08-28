@extends('admin.layouts.app')

@section('title','Add Blog Section')

@section('page-title','Add Blog Section')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Blog Section</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.blog-sections.store') }}"
            method="POST">

            @csrf

            <div class="mb-3">

                <label>Badge</label>

                <input type="text"
                    name="badge"
                    class="form-control"
                    value="{{ old('badge') }}">

            </div>

            <div class="mb-3">

                <label>Title</label>

                <input type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title') }}">

            </div>

            <button type="submit"
                class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Save

            </button>

            <a href="{{ route('admin.blog-sections.index') }}"
                class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection