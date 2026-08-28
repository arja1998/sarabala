@extends('admin.layouts.app')

@section('title','Add FAQ Section')

@section('page-title','Add FAQ Section')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add FAQ Section</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.faq-sections.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label>Badge</label>

                <input type="text"
                    name="badge"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Title</label>

                <input type="text"
                    name="title"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Phone</label>

                <input type="text"
                    name="phone"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Email</label>

                <input type="email"
                    name="email"
                    class="form-control">

            </div>

            <button class="btn btn-primary">

                Save

            </button>

        </form>

    </div>

</div>

@endsection