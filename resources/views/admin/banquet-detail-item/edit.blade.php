@extends('admin.layouts.app')

@section('title','Edit Detail Item')

@section('page-title','Edit Detail Item')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit Detail Item</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.detail-items.update',[$section->id,$item->id]) }}" method="POST">

            @csrf

            @method('PUT')

            <div class="mb-3">

                <label>Title</label>

                <input type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title',$item->title) }}">

            </div>

            <div class="mb-3">

                <label>Value</label>

                <input type="text"
                    name="value"
                    class="form-control"
                    value="{{ old('value',$item->value) }}">

            </div>

            <div class="mb-3">

                <label>Serial</label>

                <input type="number"
                    name="serial"
                    class="form-control"
                    value="{{ old('serial',$item->serial) }}">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select name="status" class="form-select">

                    <option value="1" {{ $item->status ? 'selected' : '' }}>Active</option>

                    <option value="0" {{ !$item->status ? 'selected' : '' }}>Inactive</option>

                </select>

            </div>

            <button class="btn btn-primary">

                Update Item

            </button>

        </form>

    </div>

</div>

@endsection