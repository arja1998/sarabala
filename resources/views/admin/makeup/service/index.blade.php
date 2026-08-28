@extends('admin.layouts.app')

@section('title', 'Makeup Services')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4 class="mb-0">Makeup Services</h4>

            <a href="{{ route('admin.admin.makeup-services.create') }}" class="btn btn-primary">

                <i class="fas fa-plus"></i>

                Add Service

            </a>

        </div>

        <div class="card-body">

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th width="80">#</th>

                            <th>Service Name</th>

                            <th width="120">Sort Order</th>

                            <th width="120">Status</th>

                            <th width="180" class="text-center">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($services as $key => $service)

                            <tr>

                                <td>{{ $key + 1 }}</td>

                                <td>{{ $service->title }}</td>

                                <td>{{ $service->sort_order }}</td>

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

                                <td class="text-center">

                                    <a href="{{ route('admin.admin.makeup-services.edit',$service->id) }}"
                                       class="btn btn-warning btn-sm">

                                        <i class="fas fa-edit"></i>

                                    </a>

                                    <form action="{{ route('admin.admin.makeup-services.destroy',$service->id) }}"
                                          method="POST"
                                          style="display:inline-block"
                                          onsubmit="return confirm('Are you sure you want to delete this service?');">

                                        @csrf

                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center py-5">

                                    <h5>No makeup services found.</h5>

                                    <a href="{{ route('admin.admin.makeup-services.create') }}"
                                       class="btn btn-primary mt-3">

                                        Add First Service

                                    </a>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection