@extends('admin.layouts.app')

@section('title','Edit Package Item')

@section('content')

<div class="container-fluid">

<div class="card">

<div class="card-header d-flex justify-content-between align-items-center">

<h4>Edit Package Item</h4>

<a href="{{ route('admin.admin.makeup-package-items.index') }}"
class="btn btn-secondary">

Back

</a>

</div>

<div class="card-body">

<form
action="{{ route('admin.admin.makeup-package-items.update',$item->id) }}"
method="POST">

@csrf

@method('PUT')

<div class="mb-3">

<label>Package</label>

<select
name="package_id"
class="form-select"
required>

@foreach($packages as $package)

<option
value="{{ $package->id }}"
{{ $item->package_id==$package->id?'selected':'' }}>

{{ $package->service->title }} → {{ $package->package_name }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Brand Name</label>

<input
type="text"
name="brand_name"
class="form-control"
value="{{ $item->brand_name }}"
required>

</div>

<div class="mb-3">

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
class="form-control"
value="{{ $item->price }}"
required>

</div>

<div class="mb-3">

<label>Sort Order</label>

<input
type="number"
name="sort_order"
class="form-control"
value="{{ $item->sort_order }}">

</div>

<div class="mb-4">

<label>Status</label>

<select
name="status"
class="form-select">

<option value="1" {{ $item->status ? 'selected' : '' }}>

Active

</option>

<option value="0" {{ !$item->status ? 'selected' : '' }}>

Inactive

</option>

</select>

</div>

<button class="btn btn-success">

Update Package Item

</button>

</form>

</div>

</div>

</div>

@endsection