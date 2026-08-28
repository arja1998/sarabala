@extends('admin.layouts.app')

@section('title', 'Makeup Packages')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4 class="mb-0">Makeup Packages</h4>

            <a href="{{ route('admin.admin.makeup-packages.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Package
            </a>

        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">#</th>

                            <th>Service</th>

                            <th>Package</th>

                            <th width="120">Sort Order</th>

                            <th width="100">Status</th>

                            <th width="160" class="text-center">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($packages as $key => $package)

                            <tr>

                                <td>{{ $key+1 }}</td>

                                <td>{{ $package->service->title }}</td>

                                <td>{{ $package->package_name }}</td>

                                <td>{{ $package->sort_order }}</td>

                                <td>

                                    @if($package->status)

                                        <span class="badge bg-success">Active</span>

                                    @else

                                        <span class="badge bg-danger">Inactive</span>

                                    @endif

                                </td>

                                <td class="text-center">

                                    <a href="{{ route('admin.admin.makeup-packages.edit',$package->id) }}"
                                       class="btn btn-warning btn-sm">

                                        <i class="fas fa-edit"></i>

                                    </a>

                                    <form action="{{ route('admin.admin.makeup-packages.destroy',$package->id) }}"
                                          method="POST"
                                          style="display:inline-block"
                                          onsubmit="return confirm('Delete this package?')">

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

                                <td colspan="6" class="text-center py-5">

                                    No Package Found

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