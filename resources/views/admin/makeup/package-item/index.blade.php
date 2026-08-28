@extends('admin.layouts.app')

@section('title','Package Items')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4 class="mb-0">Package Items</h4>

            <a href="{{ route('admin.admin.makeup-package-items.create') }}" class="btn btn-primary">

                <i class="fas fa-plus"></i>

                Add Package Item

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

                            <th>Brand</th>

                            <th width="120">Price</th>

                            <th width="100">Sort</th>

                            <th width="100">Status</th>

                            <th width="170" class="text-center">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($items as $key => $item)

                        <tr>

                            <td>{{ $key+1 }}</td>

                            <td>{{ $item->package->service->title }}</td>

                            <td>{{ $item->package->package_name }}</td>

                            <td>{{ $item->brand_name }}</td>

                            <td>₹{{ number_format($item->price,2) }}</td>

                            <td>{{ $item->sort_order }}</td>

                            <td>

                                @if($item->status)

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

                                <a href="{{ route('admin.admin.makeup-package-items.edit',$item->id) }}"
                                   class="btn btn-warning btn-sm">

                                    <i class="fas fa-edit"></i>

                                </a>

                                <form
                                    action="{{ route('admin.admin.makeup-package-items.destroy',$item->id) }}"
                                    method="POST"
                                    style="display:inline-block"
                                    onsubmit="return confirm('Delete this item?')">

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

                            <td colspan="8" class="text-center py-5">

                                No Package Items Found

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