@extends('admin.layouts.app')

@section('title','Import Photography Packages')

@section('page-title','Import Photography Packages')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Import Master Package CSV</h5>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('admin.photography.import.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">

                <label class="form-label">

                    Upload CSV File

                </label>

                <input
                    type="file"
                    name="csv"
                    class="form-control"
                    accept=".csv"
                    required>

                <small class="text-muted">

                    Upload your master photography package CSV.

                </small>

            </div>

            <button
                class="btn btn-success">

                <i class="fas fa-file-import"></i>

                Import Packages

            </button>

        </form>

    </div>

</div>

@endsection