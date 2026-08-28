@extends('admin.layouts.app')

@section('title','Banquet Packages')

@section('page-title',$banquetPage->title.' Packages')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5>{{ $banquetPage->title }} Packages</h5>

        <a href="{{ route('admin.banquet-packages.create',$banquetPage->id) }}"
            class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Package

        </a>

    </div>

    <div class="card-body">

        @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

        @endif

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Title</th>

                    <th>Serial</th>

                    <th>Status</th>

                    <th width="250">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($packages as $package)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $package->title }}</td>

                    <td>{{ $package->serial }}</td>

                    <td>

                        @if($package->status)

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

<a href="{{ route('admin.package-items.index',$package->id) }}"
    class="btn btn-info btn-sm">

    <i class="bi bi-list-ul"></i>

</a>

                        <a href="{{ route('admin.banquet-packages.edit',[$banquetPage->id,$package->id]) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('admin.banquet-packages.destroy',[$banquetPage->id,$package->id]) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                onclick="return confirm('Delete Package?')"
                                class="btn btn-danger btn-sm">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5"
                        class="text-center">

                        No Packages Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection