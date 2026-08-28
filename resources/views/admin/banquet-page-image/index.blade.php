@extends('admin.layouts.app')

@section('title','Banquet Gallery')

@section('page-title',$banquetPage->title.' Gallery')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5>{{ $banquetPage->title }} Gallery</h5>

        <a href="{{ route('admin.banquet-pages.images.create',$banquetPage->id) }}"
            class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Images

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th width="120">Image</th>

                    <th width="120">Serial</th>

                    <th width="180">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($images as $image)

                <tr>

                    <td>

                        <img src="{{ asset('uploads/banquet-pages/'.$image->image) }}"
                             width="100"
                             class="rounded">

                    </td>

                    <td>

                        {{ $image->serial }}

                    </td>

                    <td>

                        <a href="{{ route('admin.banquet-pages.images.edit',[$banquetPage->id,$image->id]) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('admin.banquet-pages.images.destroy',[$banquetPage->id,$image->id]) }}"
                              method="POST"
                              class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                onclick="return confirm('Delete image?')"
                                class="btn btn-danger btn-sm">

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