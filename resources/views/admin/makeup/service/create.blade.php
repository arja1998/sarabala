@extends('admin.layouts.app')

@section('title', 'Add Makeup Service')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4 class="mb-0">Add Makeup Service</h4>

            <a href="{{ route('admin.admin.makeup-services.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>

        </div>

        <div class="card-body">

            @if($errors->any())

                <div class="alert alert-danger">

                    <ul class="mb-0">

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('admin.admin.makeup-services.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">Service Name <span class="text-danger">*</span></label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title') }}"
                        placeholder="Example: Bridal Makeover"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">Sort Order</label>

                    <input
                        type="number"
                        name="sort_order"
                        class="form-control"
                        value="{{ old('sort_order',0) }}"
                        required>

                </div>

                <div class="mb-4">

                    <label class="form-label">Status</label>

                    <select name="status" class="form-select">

                        <option value="1" {{ old('status')=='1' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="0" {{ old('status')=='0' ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                </div>

                <button type="submit" class="btn btn-success">

                    <i class="fas fa-save"></i>

                    Save Service

                </button>

            </form>

        </div>

    </div>

</div>

@endsection