@extends('admin.layouts.app')

@section('title', 'Booking Details')

@section('content')

<div class="content-wrapper">

    <section class="content-header">

        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">

                    <h1>Booking Details</h1>

                </div>

                <div class="col-sm-6 text-right">

                    <a href="{{ route('admin.admin.bookings.index') }}"
                       class="btn btn-secondary">

                        <i class="fas fa-arrow-left"></i>

                        Back

                    </a>

                </div>

            </div>

        </div>

    </section>

    <section class="content">

        <div class="container-fluid">

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <div class="card">

                <div class="card-header">

                    <h3 class="card-title">

                        Booking Information

                    </h3>

                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6">

                            <table class="table table-bordered">

                                <tr>

                                    <th width="40%">Service Category</th>

                                    <td>{{ $booking->service_category }}</td>

                                </tr>

                                <tr>

                                    <th>Sub Category</th>

                                    <td>{{ $booking->sub_category ?: '-' }}</td>

                                </tr>

                                <tr>

                                    <th>Package Name</th>

                                    <td>{{ $booking->package_name ?: '-' }}</td>

                                </tr>

                                <tr>

                                    <th>Event Date</th>

                                    <td>{{ \Carbon\Carbon::parse($booking->event_date)->format('d M Y') }}</td>

                                </tr>

                                <tr>

                                    <th>Preferred Time</th>

                                    <td>{{ $booking->event_time ?: '-' }}</td>

                                </tr>

                            </table>

                        </div>

                        <div class="col-md-6">

                            <table class="table table-bordered">

                                <tr>

                                    <th width="40%">Full Name</th>

                                    <td>{{ $booking->full_name }}</td>

                                </tr>

                                <tr>

                                    <th>Phone</th>

                                    <td>{{ $booking->phone }}</td>

                                </tr>

                                <tr>

                                    <th>Email</th>

                                    <td>{{ $booking->email }}</td>

                                </tr>

                                <tr>

                                    <th>GST Required</th>

                                    <td>

                                        {{ $booking->gst_required ? 'Yes' : 'No' }}

                                    </td>

                                </tr>

                                <tr>

                                    <th>Status</th>

                                    <td>

                                        @if($booking->status=='Pending')

                                            <span class="badge badge-warning">

                                                Pending

                                            </span>

                                        @elseif($booking->status=='Confirmed')

                                            <span class="badge badge-success">

                                                Confirmed

                                            </span>

                                        @else

                                            <span class="badge badge-danger">

                                                Cancelled

                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            </table>

                        </div>

                    </div>

                    <div class="row mt-4">

                        <div class="col-md-12">

                            <h5>

                                Permanent Address

                            </h5>

                            <div class="border rounded p-3">

                                {{ $booking->address }}

                            </div>

                        </div>

                    </div>

                    <div class="row mt-4">

                        <div class="col-md-6">

                            <h5>

                                Identity Proof

                            </h5>

                            @if($booking->identity_proof)

                                <a href="{{ asset('storage/'.$booking->identity_proof) }}"
                                   target="_blank"
                                   class="btn btn-primary">

                                    <i class="fas fa-file"></i>

                                    View Document

                                </a>

                            @else

                                <span class="text-muted">

                                    No document uploaded

                                </span>

                            @endif

                        </div>

                        <div class="col-md-6">

                            <h5>

                                Update Booking Status

                            </h5>

                            <form action="{{ route('admin.admin.bookings.status',$booking->id) }}"
                                  method="POST">

                                @csrf

                                @method('PATCH')

                                <div class="input-group">

                                    <select
                                        name="status"
                                        class="form-control">

                                        <option value="Pending"
                                            {{ $booking->status=='Pending' ? 'selected' : '' }}>

                                            Pending

                                        </option>

                                        <option value="Confirmed"
                                            {{ $booking->status=='Confirmed' ? 'selected' : '' }}>

                                            Confirmed

                                        </option>

                                        <option value="Cancelled"
                                            {{ $booking->status=='Cancelled' ? 'selected' : '' }}>

                                            Cancelled

                                        </option>

                                    </select>

                                    <div class="input-group-append">

                                        <button
                                            class="btn btn-success"
                                            type="submit">

                                            Update

                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection