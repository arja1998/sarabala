@extends('admin.layouts.app')

@section('title','Enquiries')

@section('page-title','Enquiries')

@section('content')

<div class="card card-dark">

    <div class="card-header">

        <h5>Enquiry List</h5>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover align-middle">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Name</th>

                    <th>Phone</th>

                    <th>Event Type</th>

                    <th>Event Date</th>

                    <th>Status</th>

                    <th width="180">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($enquiries as $enquiry)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $enquiry->name }}</td>

                    <td>{{ $enquiry->phone }}</td>

                    <td>{{ $enquiry->event_type }}</td>

                    <td>{{ date('d M Y',strtotime($enquiry->event_date)) }}</td>

                    <td>

                        @if($enquiry->is_read)

                            <span class="badge bg-success">

                                Read

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Unread

                            </span>

                        @endif

                    </td>

                    <td>

                        <a href="{{ route('admin.enquiries.show',$enquiry->id) }}"
                            class="btn btn-info btn-sm">

                            <i class="bi bi-eye"></i>

                        </a>

                        <form
                            action="{{ route('admin.enquiries.destroy',$enquiry->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this enquiry?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center">

                        No Enquiries Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection