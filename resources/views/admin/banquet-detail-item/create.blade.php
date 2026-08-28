@extends('admin.layouts.app')

@section('title','Add Detail Item')

@section('page-title','Add Detail Item')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Detail Item</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.detail-items.store',$section->id) }}" method="POST">

            @csrf

            <div class="mb-3">

                <label>Title</label>

                <input type="text"
                    name="title"
                    class="form-control"
                    placeholder="Chair">

            </div>

            <div class="mb-3">

                <label>Value</label>

                <input type="text"
                    name="value"
                    class="form-control"
                    placeholder="250">

            </div>

            <div class="mb-3">

                <label>Serial</label>

                <input type="number"
                    name="serial"
                    value="1"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select name="status" class="form-select">

                    <option value="1">Active</option>

                    <option value="0">Inactive</option>

                </select>

            </div>

            <button class="btn btn-primary">

                Save Item

            </button>

        </form>

    </div>

</div>

@endsection