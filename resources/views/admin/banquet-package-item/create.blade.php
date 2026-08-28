@extends('admin.layouts.app')

@section('content')

<div class="card">

<div class="card-header">

<h5>Add Package Item</h5>

</div>

<div class="card-body">

<form action="{{ route('admin.package-items.store',$package->id) }}" method="POST">

@csrf

<div class="mb-3">

<label>Duration</label>

<input type="text" name="duration" class="form-control">

</div>

<div class="mb-3">

<label>Kitchen Entry</label>

<input type="text" name="kitchen_entry" class="form-control">

</div>

<div class="mb-3">

<label>Price</label>

<input type="number" name="price" class="form-control">

</div>

<div class="mb-3">

<label>Serial</label>

<input type="number" name="serial" value="1" class="form-control">

</div>

<div class="mb-3">

<label>Status</label>

<select name="status" class="form-select">

<option value="1">Active</option>

<option value="0">Inactive</option>

</select>

</div>

<button class="btn btn-primary">

Save

</button>

</form>

</div>

</div>

@endsection