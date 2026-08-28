@extends('admin.layouts.app')

@section('title', 'Import Catering CSV')

@section('content')

<div class="content-wrapper">

    <section class="content-header">

        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1>Import Catering CSV</h1>
                </div>

                <div class="col-sm-6 text-right">

                    <a href="{{ route('admin.category.index') }}"
                        class="btn btn-secondary">

                        <i class="fas fa-arrow-left"></i>
                        Back

                    </a>

                </div>

            </div>

        </div>

    </section>

    <section class="content">

        <div class="container-fluid">

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            @if($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <div class="card card-primary">

                <div class="card-header">

                    <h3 class="card-title">

                        Upload Catering CSV

                    </h3>

                </div>

                <form
                    action="{{ route('admin.admin.catering.import.store') }}"
                    method="POST"
                    enctype="multipart/form-data">

                    @csrf

                    <div class="card-body">

                        <div class="form-group">

                            <label>Select CSV File</label>

                            <input
                                type="file"
                                name="csv_file"
                                class="form-control"
                                accept=".csv"
                                required>

                            <small class="text-muted">

                                Only CSV files are allowed.

                            </small>

                        </div>

                        <div class="alert alert-info mb-0">

                            <strong>Importer will automatically:</strong>

                            <ul class="mb-0 mt-2">

                                <li>Create Catering Categories.</li>

                                <li>Create Packages.</li>

                                <li>Import Menu Items.</li>

                                <li>Import Guest-wise Pricing.</li>

                                <li>Skip duplicate categories and packages.</li>

                            </ul>

                        </div>

                    </div>

                    <div class="card-footer">

                        <button
                            class="btn btn-primary">

                            <i class="fas fa-file-import"></i>

                            Import CSV

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </section>

</div>

@endsection