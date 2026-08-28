@extends('admin.layouts.app')

@section('title', 'Testimonial Section')

@section('page-title', 'Testimonial Section')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Testimonial Section</h5>

        <a href="{{ route('admin.testimonial-sections.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Section

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th width="60">#</th>

                    <th>Badge</th>

                    <th>Title</th>

                    <th>Review Text</th>

                    <th width="150">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($testimonialSections as $testimonialSection)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $testimonialSection->badge }}</td>

                    <td>{{ $testimonialSection->title }}</td>

                    <td>{{ $testimonialSection->review_text }}</td>

                    <td>

                        <a href="{{ route('admin.testimonial-sections.edit',$testimonialSection->id) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('admin.testimonial-sections.destroy',$testimonialSection->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                type="submit"
                                onclick="return confirm('Delete this section?')"
                                class="btn btn-danger btn-sm">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center">

                        No Data Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection