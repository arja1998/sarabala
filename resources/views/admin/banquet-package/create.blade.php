@extends('admin.layouts.app')

@section('title','Add Package')

@section('page-title','Add Package')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Package</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.banquet-packages.store',$banquetPage->id) }}"
            method="POST">

            @csrf

            <div class="mb-3">

                <label>Package Name</label>

                <input type="text"
                    name="title"
                    class="form-control"
                    placeholder="Marriage">

            </div>

            <div class="mb-3">

                <label>Serial</label>

                <input type="number"
                    name="serial"
                    class="form-control"
                    value="1">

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

            <button class="btn btn-primary">

                Save Package

            </button>

        </form>

    </div>

</div>

@endsection