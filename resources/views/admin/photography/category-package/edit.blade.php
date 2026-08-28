@extends('admin.layouts.app')

@section('title','Assign Packages')

@section('page-title','Assign Packages')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>

            Assign Packages

            <small class="text-light">

                ({{ $category->title }})

            </small>

        </h5>

    </div>

    <form method="POST"
          action="{{ route('admin.photography.category-packages.update',$category) }}">

        @csrf

        <div class="card-body">

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <div class="row">

                @foreach($packages as $package)

                    <div class="col-md-4 mb-3">

                        <div class="card">

                            <div class="card-body">

                                <div class="form-check">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="packages[]"
                                        value="{{ $package->id }}"
                                        id="package{{ $package->id }}"
                                        {{ $category->packages->contains($package->id) ? 'checked' : '' }}>

                                    <label
                                        class="form-check-label"
                                        for="package{{ $package->id }}">

                                        <strong>

                                            {{ $package->package_name }}

                                        </strong>

                                        <br>

                                        ₹{{ number_format($package->price,2) }}

                                    </label>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

        <div class="card-footer">

            <button class="btn btn-success">

                <i class="fas fa-save"></i>

                Save Packages

            </button>

            <a href="{{ route('admin.photography.categories.index') }}"
               class="btn btn-secondary">

                Back

            </a>

        </div>

    </form>

</div>

@endsection