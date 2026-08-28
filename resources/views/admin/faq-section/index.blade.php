@extends('admin.layouts.app')

@section('title','FAQ Section')

@section('page-title','FAQ Section')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">FAQ Section</h5>

        <a href="{{ route('admin.faq-sections.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add FAQ Section

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Badge</th>

                    <th>Title</th>

                    <th>Phone</th>

                    <th>Email</th>

                    <th width="180">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($faqSections as $section)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $section->badge }}</td>

                    <td>{{ $section->title }}</td>

                    <td>{{ $section->phone }}</td>

                    <td>{{ $section->email }}</td>

                    <td>

                        <a href="{{ route('admin.faq-sections.edit',$section->id) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('admin.faq-sections.destroy',$section->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this section?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center">

                        No Data Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection