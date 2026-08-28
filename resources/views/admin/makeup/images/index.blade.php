@extends('admin.layouts.app')

@section('title', 'Makeup Slider Images')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4 class="mb-0">Makeup Slider Images</h4>

            <a href="{{ route('admin.makeup-images.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Image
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

                            <th width="180">Image</th>

                            <th>Image Name</th>

                            <th width="120">Sort Order</th>

                            <th width="180">Created At</th>

                            <th width="180" class="text-center">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($images as $key => $image)

                            <tr>

                                <td>{{ $key + 1 }}</td>

                                <td>

                                    <img
                                        src="{{ asset('uploads/makeup/'.$image->image) }}"
                                        class="img-thumbnail"
                                        style="width:120px;height:80px;object-fit:cover;">

                                </td>

                                <td>{{ $image->image }}</td>

                                <td>{{ $image->sort_order }}</td>

                                <td>{{ $image->created_at->format('d M Y') }}</td>

                                <td class="text-center">

                                    <a href="{{ route('admin.makeup-images.edit',$image->id) }}"
                                       class="btn btn-warning btn-sm">

                                        <i class="fas fa-edit"></i>

                                    </a>

                                    <form action="{{ route('admin.makeup-images.destroy',$image->id) }}"
                                          method="POST"
                                          style="display:inline-block"
                                          onsubmit="return confirm('Are you sure you want to delete this image?');">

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

                                    <h5>No slider images found.</h5>

                                    <a href="{{ route('admin.makeup-images.create') }}"
                                       class="btn btn-primary mt-3">

                                        Add First Image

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