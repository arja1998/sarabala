@extends('admin.layouts.app')

@section('title','Edit FAQ Section')

@section('page-title','Edit FAQ Section')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit FAQ Section</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.faq-sections.update',$faqSection->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Badge</label>

                <input type="text"
                    name="badge"
                    class="form-control"
                    value="{{ $faqSection->badge }}">

            </div>

            <div class="mb-3">

                <label>Title</label>

                <input type="text"
                    name="title"
                    class="form-control"
                    value="{{ $faqSection->title }}">

            </div>

            <div class="mb-3">

                <label>Phone</label>

                <input type="text"
                    name="phone"
                    class="form-control"
                    value="{{ $faqSection->phone }}">

            </div>

            <div class="mb-3">

                <label>Email</label>

                <input type="email"
                    name="email"
                    class="form-control"
                    value="{{ $faqSection->email }}">

            </div>

            <button class="btn btn-primary">

                Update

            </button>

        </form>

    </div>

</div>

@endsection