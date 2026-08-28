@extends('admin.layouts.app')

@section('title','Service Banner')

@section('page-title','Service Banner')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Service Banner</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.service-page.update') }}"
            method="POST">

            @csrf

            @method('PUT')

            <div class="mb-3">

                <label>Title</label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title',$servicePage->title) }}">

            </div>

            <div class="mb-3">

                <label>Description</label>

                <textarea
                    name="description"
                    rows="6"
                    class="form-control">{{ old('description',$servicePage->description) }}</textarea>

            </div>

            <button class="btn btn-primary">

                Update

            </button>

        </form>

    </div>

</div>

@endsection