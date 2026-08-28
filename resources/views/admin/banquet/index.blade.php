@extends('admin.layouts.app')

@section('title','Banquet')

@section('page-title','Banquet')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Banquet List</h5>

        <a href="{{ route('admin.banquets.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Banquet

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Image</th>

                    <th>Title</th>

                    <th>Serial</th>

                    <th>Status</th>

                    <th width="150">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($banquets as $banquet)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>

                        <img src="{{ asset($banquet->image) }}" width="120">

                    </td>

                    <td>{{ $banquet->title }}</td>

                    <td>{{ $banquet->serial }}</td>

                    <td>

                        {{ $banquet->status ? 'Active' : 'Inactive' }}

                    </td>

                    <td>

                        <a href="{{ route('admin.banquets.edit',$banquet->id) }}" class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('admin.banquets.destroy',$banquet->id) }}"
                              method="POST"
                              class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Delete this banquet?')" class="btn btn-danger btn-sm">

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