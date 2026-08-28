@extends('admin.layouts.app')

@section('title','Edit Makeup Package')

@section('content')

<div class="container-fluid">

<div class="card">

<div class="card-header d-flex justify-content-between align-items-center">

<h4>Edit Makeup Package</h4>

<a href="{{ route('admin.admin.makeup-packages.index') }}"
class="btn btn-secondary">

Back

</a>

</div>

<div class="card-body">

<form action="{{ route('admin.admin.makeup-packages.update',$package->id) }}"
method="POST">

@csrf

@method('PUT')

<div class="mb-3">

<label>Service</label>

<select name="makeup_service_id"
class="form-select"
required>

@foreach($services as $service)

<option value="{{ $service->id }}"
{{ $package->makeup_service_id==$service->id?'selected':'' }}>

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
value="{{ $package->package_name }}"
required>

</div>

<div class="mb-3">

<label>Sort Order</label>

<input type="number"
name="sort_order"
class="form-control"
value="{{ $package->sort_order }}">

</div>

<div class="mb-4">

<label>Status</label>

<select name="status"
class="form-select">

<option value="1"
{{ $package->status?'selected':'' }}>

Active

</option>

<option value="0"
{{ !$package->status?'selected':'' }}>

Inactive

</option>

</select>

</div>

<button class="btn btn-success">

Update Package

</button>

</form>

</div>

</div>

</div>

@endsection