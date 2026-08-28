@extends('admin.layouts.app')

@section('title','Add Makeup Package')

@section('content')

<div class="container-fluid">

<div class="card">

<div class="card-header d-flex justify-content-between align-items-center">

<h4>Add Makeup Package</h4>

<a href="{{ route('admin.admin.makeup-packages.index') }}"
class="btn btn-secondary">

Back

</a>

</div>

<div class="card-body">

<form action="{{ route('admin.admin.makeup-packages.store') }}"
method="POST">

@csrf

<div class="mb-3">

<label>Service</label>

<select name="makeup_service_id" class="form-select" required>

<option value="">Select Service</option>

@foreach($services as $service)

<option value="{{ $service->id }}">

{{ $service->title }}

</option>

@endforeach

</select>

</div>

<div class="mb-3">

<label>Package Name</label>

<input type="text"
name="package_name"
class="form-control"
placeholder="Ultra HD"
required>

</div>

<div class="mb-3">

<label>Sort Order</label>

<input type="number"
name="sort_order"
class="form-control"
value="0">

</div>

<div class="mb-4">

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

<button class="btn btn-success">

Save Package

</button>

</form>

</div>

</div>

</div>

@endsection