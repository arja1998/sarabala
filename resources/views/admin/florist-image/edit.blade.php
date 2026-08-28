@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

<div class="card">

<div class="card-header">

<h4>

Edit Gallery Image

</h4>

</div>

<div class="card-body">

<form action="{{ route('admin.admin.florist.images.update',[$service->id,$image->id]) }}"
      method="POST"
      enctype="multipart/form-data">

@csrf

@method('PUT')

<div class="mb-3">

<label>

Current Image

</label>

<br>

<img src="{{ asset('uploads/florist/'.$image->image) }}"
     width="220"
     class="img-thumbnail">

</div>

<div class="mb-3">

<label>

Change Image

</label>

<input type="file"
       name="image"
       class="form-control">

</div>

<div class="mb-3">

<label>

Serial

</label>

<input type="number"
       name="serial"
       class="form-control"
       value="{{ $image->serial }}">

</div>

<div class="mb-3">

<label>

Status

</label>

<select name="status"
        class="form-select">

<option value="1"
{{ $image->status ? 'selected' : '' }}>

Active

</option>

<option value="0"
{{ !$image->status ? 'selected' : '' }}>

Inactive

</option>

</select>

</div>

<button class="btn btn-success">

Update Image

</button>

</form>

</div>

</div>

</div>

@endsection