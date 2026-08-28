@extends('admin.layouts.app')

@section('title','Photography Sliders')

@section('page-title','Photography Sliders')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Photography Sliders</h5>

        <a href="{{ route('admin.photography.sliders.create') }}"
            class="btn btn-primary">

            <i class="fas fa-plus"></i>

            Add Slider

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

                <thead>

                    <tr>

                        <th width="60">#</th>

                        <th width="120">Image</th>

                        <th>Category</th>

                        <th>Title</th>

                        <th>Status</th>

                        <th>Order</th>

                        <th width="180">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($sliders as $key=>$slider)

                    <tr>

                        <td>{{ $key+1 }}</td>

                        <td>

                            <img src="{{ asset($slider->image) }}"
                                width="120">

                        </td>

                        <td>

                            {{ $slider->category->title }}

                        </td>

                        <td>

                            {{ $slider->title }}

                        </td>

                        <td>

                            @if($slider->status)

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

                            {{ $slider->sort_order }}

                        </td>

                        <td>

                            <a href="{{ route('admin.photography.sliders.edit',$slider->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form
                                action="{{ route('admin.photography.sliders.destroy',$slider->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf

                                @method('DELETE')

                                <button
                                    onclick="return confirm('Delete Slider?')"
                                    class="btn btn-danger btn-sm">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7"
                            class="text-center">

                            No Slider Found.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection