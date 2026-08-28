@extends('admin.layouts.app')

@section('title','About Us')

@section('page-title','About Us')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">About Us</h5>

        <a href="{{ route('admin.abouts.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add About

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Badge</th>

                    <th>Title</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($abouts as $about)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $about->badge }}</td>

                    <td>{{ $about->title }}</td>

                    <td>

                        <a href="{{ route('admin.abouts.edit',$about->id) }}"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>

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