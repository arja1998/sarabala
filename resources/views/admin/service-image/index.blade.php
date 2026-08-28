@extends('admin.layouts.app')

@section('title','Service Images')

@section('page-title',$service->title.' Images')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5>{{ $service->title }} Images</h5>

        <a href="{{ route('admin.services.images.create',$service->id) }}"
            class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Image

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th width="80">Image</th>

                    <th>Serial</th>

                    <th width="180">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($images as $image)

                <tr>

                    <td>

                        <img src="{{ asset('uploads/services/'.$image->image) }}"
                            width="80"
                            class="rounded">

                    </td>

                    <td>

                        {{ $image->serial }}

                    </td>

                    <td>

                        <a href="{{ route('admin.services.images.edit',[$service->id,$image->id]) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form
                            action="{{ route('admin.services.images.destroy',[$service->id,$image->id]) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete image?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="3" class="text-center">

                        No Images Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection