@extends('admin.layouts.app')

@section('title','Banquet Pages')

@section('page-title','Banquet Pages')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Banquet Pages</h5>

        <a href="{{ route('admin.banquet-pages.create') }}"
            class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Banquet

        </a>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        <table class="table table-bordered table-hover align-middle">

            <thead>

                <tr>

                    <th width="60">#</th>

                    <th width="100">Image</th>

                    <th>Title</th>

                    <th>Slug</th>

                    <th width="80">Serial</th>

                    <th width="100">Status</th>

                    <th width="220">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($banquets as $banquet)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>

                        @if($banquet->featured_image)

                            <img src="{{ asset('uploads/banquets/'.$banquet->featured_image) }}"
                                width="80"
                                class="rounded">

                        @else

                            <span class="text-muted">No Image</span>

                        @endif

                    </td>

                    <td>

                        {{ $banquet->title }}

                    </td>

                    <td>

                        {{ $banquet->slug }}

                    </td>

                    <td>

                        {{ $banquet->serial }}

                    </td>

                    <td>

                        @if($banquet->status)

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

                        <a href="{{ route('admin.banquet-pages.edit',$banquet->id) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>
                        <a href="{{ route('admin.detail-sections.index',$banquet->id) }}"
                            class="btn btn-secondary btn-sm">

                            <i class="bi bi-card-list"></i>

                        </a>

                        <a href="{{ route('admin.banquet-packages.index',$banquet->id) }}"
                    class="btn btn-success btn-sm">

                    <i class="bi bi-table"></i>

                        </a>
                        <a href="{{ route('admin.banquet-pages.images.index',$banquet->id) }}"
                        class="btn btn-info btn-sm">

                        <i class="bi bi-images"></i>

                        </a>

                        <form
                            action="{{ route('admin.banquet-pages.destroy',$banquet->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this banquet?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center">

                        No Banquet Pages Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection