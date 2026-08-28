@extends('admin.layouts.app')

@section('title','Edit Detail Section')

@section('page-title','Edit Detail Section')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit Detail Section</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.detail-sections.update',[$banquetPage->id,$section->id]) }}"
            method="POST">

            @csrf

            @method('PUT')

            <div class="mb-3">

                <label>Section Name</label>

                <input type="text"
                    name="title"
                    value="{{ $section->title }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Serial</label>

                <input type="number"
                    name="serial"
                    value="{{ $section->serial }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select name="status"
                    class="form-select">

                    <option value="1"
                        {{ $section->status ? 'selected' : '' }}>

                        Active

                    </option>

                    <option value="0"
                        {{ !$section->status ? 'selected' : '' }}>

                        Inactive

                    </option>

                </select>

            </div>

            <button class="btn btn-primary">

                Update Section

            </button>

        </form>

    </div>

</div>

@endsection