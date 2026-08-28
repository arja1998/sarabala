@extends('admin.layouts.app')

@section('title', 'Makeup Content')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm">

        <div class="card-header">
            <h4 class="mb-0">Makeup Content</h4>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.makeup.content.update') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title', $content->title ?? '') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description 1</label>
                    <textarea
                        name="description_1"
                        class="form-control ckeditor"
                        rows="4">{{ old('description_1', $content->description_1 ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description 2</label>
                    <textarea
                        name="description_2"
                        class="form-control ckeditor"
                        rows="4">{{ old('description_2', $content->description_2 ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description 3</label>
                    <textarea
                        name="description_3"
                        class="form-control ckeditor"
                        rows="4">{{ old('description_3', $content->description_3 ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description 4</label>
                    <textarea
                        name="description_4"
                        class="form-control ckeditor"
                        rows="4">{{ old('description_4', $content->description_4 ?? '') }}</textarea>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Book Button Text</label>
                        <input
                            type="text"
                            name="book_button_text"
                            class="form-control"
                            value="{{ old('book_button_text', $content->book_button_text ?? 'Book Now') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Book Button Link</label>
                        <input
                            type="text"
                            name="book_button_link"
                            class="form-control"
                            value="{{ old('book_button_link', $content->book_button_link ?? '') }}">
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Call Button Text</label>
                        <input
                            type="text"
                            name="call_button_text"
                            class="form-control"
                            value="{{ old('call_button_text', $content->call_button_text ?? 'Request Call') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Call Number</label>
                        <input
                            type="text"
                            name="call_number"
                            class="form-control"
                            value="{{ old('call_number', $content->call_number ?? '') }}">
                    </div>

                </div>

                <button class="btn btn-primary">
                    Update Makeup Content
                </button>

            </form>

        </div>

    </div>

</div>

@endsection