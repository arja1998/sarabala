@extends('admin.layouts.app')

@section('title', 'Contact Enquiries')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h3 class="card-title">
                Contact Enquiries
            </h3>

        </div>

        <div class="card-body">

            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>

                        <tr>

                            <th width="60">#</th>

                            <th>Name</th>

                            <th>Phone</th>

                            <th>Email</th>

                            <th>Subject</th>

                            <th>Status</th>

                            <th>Date</th>

                            <th width="150">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($enquiries as $key => $enquiry)

                            <tr>

                                <td>
                                    {{ $enquiries->firstItem() + $key }}
                                </td>

                                <td>
                                    {{ $enquiry->name }}
                                </td>

                                <td>
                                    {{ $enquiry->phone }}
                                </td>

                                <td>
                                    {{ $enquiry->email }}
                                </td>

                                <td>
                                    {{ \Illuminate\Support\Str::limit($enquiry->subject,40) }}
                                </td>

                                <td>

                                    @if($enquiry->status)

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
                                    {{ $enquiry->created_at->format('d M Y h:i A') }}
                                </td>

                                <td>

                                    <a href="{{ route('admin.contact-enquiries.show',$enquiry) }}"
                                        class="btn btn-sm btn-info">

                                        <i class="fas fa-eye"></i>

                                    </a>

                                    <form
                                        action="{{ route('admin.contact-enquiries.destroy',$enquiry) }}"
                                        method="POST"
                                        class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this enquiry?')">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8" class="text-center">

                                    No enquiries found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $enquiries->links() }}

            </div>

        </div>

    </div>

</div>

@endsection