@extends('admin.layouts.app')

@section('title','View Enquiry')

@section('page-title','View Enquiry')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between">

        <h5>Enquiry Details</h5>

        <a href="{{ route('admin.enquiries.index') }}"
            class="btn btn-secondary">

            Back

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <tr>

                <th width="220">Name</th>

                <td>{{ $enquiry->name }}</td>

            </tr>

            <tr>

                <th>Email</th>

                <td>{{ $enquiry->email }}</td>

            </tr>

            <tr>

                <th>Phone</th>

                <td>{{ $enquiry->phone }}</td>

            </tr>

            <tr>

                <th>Event Type</th>

                <td>{{ $enquiry->event_type }}</td>

            </tr>

            <tr>

                <th>Event Date</th>

                <td>{{ date('d M Y',strtotime($enquiry->event_date)) }}</td>

            </tr>

            <tr>

                <th>Headcount</th>

                <td>{{ $enquiry->headcount }}</td>

            </tr>

            <tr>

                <th>Package</th>

                <td>{{ $enquiry->package }}</td>

            </tr>

            <tr>

                <th>Location</th>

                <td>{{ $enquiry->location }}</td>

            </tr>

            <tr>

                <th>Submitted On</th>

                <td>{{ $enquiry->created_at->format('d M Y h:i A') }}</td>

            </tr>

        </table>

    </div>

</div>

@endsection