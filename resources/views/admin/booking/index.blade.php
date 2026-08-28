@extends('admin.layouts.app')

@section('title', 'Bookings')

@section('content')

<div class="content-wrapper">

    <section class="content-header">

        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">

                    <h1>Bookings</h1>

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

                        Booking List

                    </h3>

                </div>

                <div class="card-body">

                    <table id="bookingTable" class="table table-bordered table-hover">

                        <thead>

                            <tr>

                                <th>#</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Service</th>
                                <th>Event Date</th>
                                <th>Status</th>
                                <th width="170">Action</th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($bookings as $booking)

                                <tr>

                                    <td>

                                        {{ $loop->iteration }}

                                    </td>

                                    <td>

                                        {{ $booking->full_name }}

                                    </td>

                                    <td>

                                        {{ $booking->phone }}

                                    </td>

                                    <td>

                                        {{ $booking->service_category }}

                                    </td>

                                    <td>

                                        {{ \Carbon\Carbon::parse($booking->event_date)->format('d M Y') }}

                                    </td>

                                    <td>

                                        @if($booking->status == 'Pending')

                                            <span class="badg">

                                                Pending

                                            </span>

                                        @elseif($booking->status == 'Confirmed')

                                            <span class="badg">

                                                Confirmed

                                            </span>

                                        @else

                                            <span class="badg">

                                                Cancelled

                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <a href="{{ route('admin.admin.bookings.show', $booking->id) }}"
                                           class="btn btn-sm btn-info">

                                            <i class="fas fa-eye"></i>

                                        </a>

                                        <form action="{{ route('admin.admin.bookings.destroy', $booking->id) }}"
                                              method="POST"
                                              class="d-inline">

                                            @csrf

                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('Delete this booking?')">

                                                <i class="fas fa-trash"></i>

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection

@section('scripts')

<script>

$(function(){

    $('#bookingTable').DataTable({

        responsive:true,

        autoWidth:false,

        ordering:true,

        pageLength:10

    });

});

</script>

@endsection