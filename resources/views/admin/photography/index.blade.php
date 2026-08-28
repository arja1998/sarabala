@extends('admin.layouts.app')

@section('title','Photography')

@section('page-title','Photography')

@section('content')

<div class="row">

    <div class="col-lg-4 col-md-6 mb-4">

        <div class="card card-primary shadow-sm h-100">

            <div class="card-header">

                <h5 class="mb-0">
                    <i class="fas fa-folder-open mr-2"></i>
                    Categories
                </h5>

            </div>

            <div class="card-body">

                <p class="text-muted mb-4">
                    Create and manage photography categories like Marriage,
                    Reception, Birthday, Pre Wedding etc.
                </p>

                <a href="{{ route('admin.photography.categories.index') }}"
                    class="btn btn-primary">

                    Manage Categories

                </a>

            </div>

        </div>

    </div>

    <div class="col-lg-4 col-md-6 mb-4">

        <div class="card card-success shadow-sm h-100">

            <div class="card-header">

                <h5 class="mb-0">
                    <i class="fas fa-images mr-2"></i>
                    Sliders
                </h5>

            </div>

            <div class="card-body">

                <p class="text-muted mb-4">
                    Upload and manage hero slider images for every
                    photography category.
                </p>

                <a href="{{ route('admin.photography.sliders.index') }}"
                    class="btn btn-success">

                    Manage Sliders

                </a>

            </div>

        </div>

    </div>

    <div class="col-lg-4 col-md-6 mb-4">

        <div class="card card-warning shadow-sm h-100">

            <div class="card-header">

                <h5 class="mb-0">
                    <i class="fas fa-file-csv mr-2"></i>
                    Package Import
                </h5>

            </div>

            <div class="card-body">

                <p class="text-muted mb-4">
                    Upload a CSV file and import photography packages
                    for the selected category.
                </p>

                <a href="{{ route('admin.photography.import.index') }}"
                    class="btn btn-warning">

                    Import CSV

                </a>

            </div>

        </div>

    </div>

</div>

@endsection