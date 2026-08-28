@extends('admin.layouts.app')

@section('title','Blogs')

@section('page-title','Blogs')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Blog List</h5>

        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Blog

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover align-middle">

            <thead>

                <tr>

                    <th width="60">#</th>

                    <th width="120">Image</th>

                    <th>Title</th>

                    <th>Author</th>

                    <th>Publish Date</th>

                    <th>Status</th>

                    <th width="180">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($blogs as $blog)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>

                        <img src="{{ asset($blog->image) }}"
                            width="100"
                            class="img-thumbnail">

                    </td>

                    <td>{{ $blog->title }}</td>

                    <td>{{ $blog->author }}</td>

                    <td>{{ date('d M Y',strtotime($blog->publish_date)) }}</td>

                    <td>

                        @if($blog->status)

                            <span class="badge bg-success">

                                Active

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Inactive

                            </span>

                        @endif

                    </td>

                    <td>

                        <a href="{{ route('admin.blogs.edit',$blog->id) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('admin.blogs.destroy',$blog->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this blog?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7"
                        class="text-center">

                        No Blogs Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection