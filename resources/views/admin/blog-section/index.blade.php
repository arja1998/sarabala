@extends('admin.layouts.app')

@section('title','Blog Section')

@section('page-title','Blog Section')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Blog Section</h5>

        <a href="{{ route('admin.blog-sections.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Blog Section

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th width="60">#</th>

                    <th>Badge</th>

                    <th>Title</th>

                    <th width="150">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($blogSections as $blogSection)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $blogSection->badge }}</td>

                    <td>{{ $blogSection->title }}</td>

                    <td>

                        <a href="{{ route('admin.blog-sections.edit',$blogSection->id) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('admin.blog-sections.destroy',$blogSection->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this section?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="4" class="text-center">

                        No Data Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection