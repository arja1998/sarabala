@extends('admin.layouts.app')

@section('title','Add About')

@section('page-title','Add About')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add About</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.abouts.store') }}" method="POST" onsubmit="alert('Submitting');">

            @csrf

            <div class="mb-3">

                <label>Badge</label>

                <input type="text"
                    name="badge"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Title</label>

                <input type="text"
                    name="title"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Description</label>

                <textarea
                    name="description"
                    rows="6"
                    class="form-control"></textarea>

            </div>

            <div class="mb-3">

                <label>Button Text</label>

                <input type="text"
                    name="button_text"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Button Link</label>

                <input type="text"
                    name="button_link"
                    class="form-control">

            </div>

            <button class="btn btn-primary">

                Save

            </button>

        </form>

    </div>

</div>

@endsection