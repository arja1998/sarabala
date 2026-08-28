@extends('admin.layouts.app')

@section('title','Add FAQ')

@section('page-title','Add FAQ')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Add FAQ</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.faqs.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label>Question</label>

                <input type="text"
                    name="question"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Answer</label>

                <textarea
                    name="answer"
                    rows="6"
                    class="form-control"></textarea>

            </div>

            <div class="mb-3">

                <label>Serial</label>

                <input type="number"
                    name="serial"
                    value="1"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select
                    name="status"
                    class="form-select">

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