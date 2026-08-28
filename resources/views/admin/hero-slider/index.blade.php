@extends('admin.layouts.app')

@section('title', 'Hero Slider')

@section('page-title', 'Hero Slider')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Hero Slider</h5>

        <a href="{{ route('admin.hero-sliders.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Slider

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Image</th>

                    <th>Title</th>

                    <th>Status</th>

                    <th>Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($sliders as $slider)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>

                        <img src="{{ asset($slider->image) }}"
                            width="120">

                    </td>

                    <td>{{ $slider->title }}</td>

                    <td>

                        {{ $slider->status ? 'Active' : 'Inactive' }}

                    </td>
<td>

    <a href="{{ route('admin.hero-sliders.edit',$slider->id) }}"
        class="btn btn-warning btn-sm">

        <i class="bi bi-pencil"></i>

    </a>

    <form action="{{ route('admin.hero-sliders.destroy',$slider->id) }}"
        method="POST"
        class="d-inline">

        @csrf
        @method('DELETE')

        <button
            onclick="return confirm('Delete this slider?')"
            class="btn btn-danger btn-sm">

            <i class="bi bi-trash"></i>

        </button>

    </form>

</td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center">

                        No Slider Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection