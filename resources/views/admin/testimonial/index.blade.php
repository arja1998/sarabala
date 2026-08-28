@extends('admin.layouts.app')

@section('title', 'Testimonials')

@section('page-title', 'Testimonials')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Testimonials</h5>

        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Testimonial

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th width="60">#</th>

                    <th>Client Name</th>

                    <th>Designation</th>

                    <th>Rating</th>

                    <th>Serial</th>

                    <th>Status</th>

                    <th width="150">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($testimonials as $testimonial)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $testimonial->client_name }}</td>

                    <td>{{ $testimonial->designation }}</td>

                    <td>{{ $testimonial->rating }}/5</td>

                    <td>{{ $testimonial->serial }}</td>

                    <td>{{ $testimonial->status ? 'Active' : 'Inactive' }}</td>

                    <td>

                        <a href="{{ route('admin.testimonials.edit',$testimonial->id) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('admin.testimonials.destroy',$testimonial->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this testimonial?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center">

                        No Testimonials Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection