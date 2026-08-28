@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

<div class="card">

<div class="card-header">

<h4>

Upload Gallery Images

</h4>

</div>

<div class="card-body">

<form action="{{ route('admin.admin.florist.images.store',$service->id) }}"
      method="POST"
      enctype="multipart/form-data">

@csrf

<div class="mb-3">

<label>

Select Images

</label>

<input type="file"
       name="images[]"
       multiple
       class="form-control">

</div>

<div class="mb-3">

<label>

Serial

</label>

<input type="number"
       name="serial"
       value="1"
       class="form-control">

</div>

<button class="btn btn-success">

Upload Images

</button>

</form>

</div>

</div>

</div>

@endsection