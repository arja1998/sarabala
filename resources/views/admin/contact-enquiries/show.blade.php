@extends('admin.layouts.app')

@section('title', 'View Contact Enquiry')

@section('content')

<div class="container-fluid">

    <div class="row">

        <div class="col-md-12">

            <div class="card">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <h3 class="card-title">
                        View Contact Enquiry
                    </h3>

                    <a href="{{ route('admin.contact-enquiries.index') }}"
                        class="btn btn-secondary">

                        <i class="fas fa-arrow-left"></i> Back

                    </a>

                </div>

                <div class="card-body">

                    <div class="row mb-4">

                        <div class="col-md-6">

                            <strong>Name</strong>

                            <p>{{ $contactEnquiry->name }}</p>

                        </div>

                        <div class="col-md-6">

                            <strong>Phone</strong>

                            <p>{{ $contactEnquiry->phone ?? 'N/A' }}</p>

                        </div>

                    </div>

                    <div class="row mb-4">

                        <div class="col-md-6">

                            <strong>Email</strong>

                            <p>
                                <a href="mailto:{{ $contactEnquiry->email }}">
                                    {{ $contactEnquiry->email }}
                                </a>
                            </p>

                        </div>

                        <div class="col-md-6">

                            <strong>Subject</strong>

                            <p>{{ $contactEnquiry->subject }}</p>

                        </div>

                    </div>

                    <div class="mb-4">

                        <strong>Message</strong>

                        <div class="border rounded p-3 bg-light">

                            {!! nl2br(e($contactEnquiry->message)) !!}

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <strong>Status</strong>

                            <p>

                                @if($contactEnquiry->status)

                                    <span class="badge bg-success">

                                        Read

                                    </span>

                                @else

                                    <span class="badge bg-danger">

                                        Unread

                                    </span>

                                @endif

                            </p>

                        </div>

                        <div class="col-md-6">

                            <strong>Submitted On</strong>

                            <p>{{ $contactEnquiry->created_at->format('d M Y, h:i A') }}</p>

                        </div>

                    </div>

                </div>

                <div class="card-footer text-end">

                    <form action="{{ route('admin.contact-enquiries.destroy', $contactEnquiry) }}"
                        method="POST"
                        class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-danger"
                            onclick="return confirm('Are you sure you want to delete this enquiry?')">

                            <i class="fas fa-trash"></i> Delete

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection