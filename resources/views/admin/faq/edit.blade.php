@extends('admin.layouts.app')

@section('title','Edit FAQ')

@section('page-title','Edit FAQ')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Edit FAQ</h5>

    </div>

    <div class="card-body">

        <form action="{{ route('admin.faqs.update',$faq->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Question</label>

                <input type="text"
                    name="question"
                    class="form-control"
                    value="{{ $faq->question }}">

            </div>

            <div class="mb-3">

                <label>Answer</label>

                <textarea
                    name="answer"
                    rows="6"
                    class="form-control">{{ $faq->answer }}</textarea>

            </div>

            <div class="mb-3">

                <label>Serial</label>

                <input type="number"
                    name="serial"
                    value="{{ $faq->serial }}"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Status</label>

                <select
                    name="status"
                    class="form-select">

                    <option value="1" {{ $faq->status == 1 ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="0" {{ $faq->status == 0 ? 'selected' : '' }}>
                        Inactive
                    </option>

                </select>

            </div>

            <button class="btn btn-primary">

                Update

            </button>

        </form>

    </div>

</div>

@endsection