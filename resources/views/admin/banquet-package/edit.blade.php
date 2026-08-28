@extends('admin.layouts.app')

@section('title','Edit Package')

@section('page-title','Edit Package')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit Package</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.banquet-packages.update',[$banquetPage->id,$package->id]) }}"
            method="POST">

            @csrf

            @method('PUT')

            <div class="mb-3">

                <label>Package Name</label>

                <input type="text"
                    name="title"
                    value="{{ $package->title }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Serial</label>

                <input type="number"
                    name="serial"
                    value="{{ $package->serial }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select name="status"
                    class="form-select">

                    <option value="1" {{ $package->status ? 'selected' : '' }}>

                        Active

                    </option>

                    <option value="0" {{ !$package->status ? 'selected' : '' }}>

                        Inactive

                    </option>

                </select>

            </div>

            <button class="btn btn-primary">

                Update Package

            </button>

        </form>

    </div>

</div>

@endsection