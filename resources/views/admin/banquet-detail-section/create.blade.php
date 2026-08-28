@extends('admin.layouts.app')

@section('title','Add Detail Section')

@section('page-title','Add Detail Section')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add Detail Section</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.detail-sections.store',$banquetPage->id) }}"
            method="POST">

            @csrf

            <div class="mb-3">

                <label>Section Name</label>

                <input type="text"
                    name="title"
                    class="form-control"
                    placeholder="Decorator">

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

                Save Section

            </button>

        </form>

    </div>

</div>

@endsection