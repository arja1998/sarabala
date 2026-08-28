@extends('admin.layouts.app')

@section('title','Edit Package Item')

@section('page-title','Edit Package Item')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit Package Item</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.package-items.update',[$package->id,$item->id]) }}"
              method="POST">

            @csrf

            @method('PUT')

            <div class="mb-3">

                <label>Duration</label>

                <input type="text"
                       name="duration"
                       class="form-control"
                       value="{{ old('duration',$item->duration) }}">

            </div>

            <div class="mb-3">

                <label>Kitchen Entry</label>

                <input type="text"
                       name="kitchen_entry"
                       class="form-control"
                       value="{{ old('kitchen_entry',$item->kitchen_entry) }}">

            </div>

            <div class="mb-3">

                <label>Price</label>

                <input type="number"
                       name="price"
                       class="form-control"
                       value="{{ old('price',$item->price) }}">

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

                <select name="status"
                        class="form-select">

                    <option value="1"
                        {{ $item->status ? 'selected' : '' }}>

                        Active

                    </option>

                    <option value="0"
                        {{ !$item->status ? 'selected' : '' }}>

                        Inactive

                    </option>

                </select>

            </div>

            <button type="submit"
                    class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Update Item

            </button>

            <a href="{{ route('admin.package-items.index',$package->id) }}"
               class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection