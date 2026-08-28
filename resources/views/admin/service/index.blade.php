@extends('admin.layouts.app')

@section('title','Services')

@section('page-title','Services')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Services</h5>

        <a href="{{ route('admin.services.create') }}"
            class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Service

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Title</th>

                    <th>Serial</th>

                    <th>Status</th>

                    <th width="180">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($services as $service)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $service->title }}</td>

                    <td>{{ $service->serial }}</td>

                    <td>

                        @if($service->status)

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

                        <a href="{{ route('admin.services.images.index',$service->id) }}"
    class="btn btn-info btn-sm">

    <i class="bi bi-images"></i>

</a>

                        <a href="{{ route('admin.services.edit',$service->id) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form
                            action="{{ route('admin.services.destroy',$service->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this service?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center">

                        No Services Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection