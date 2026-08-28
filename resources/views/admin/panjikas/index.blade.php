@extends('admin.layouts.app')

@section('title', 'Panjika')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="mb-0">Panjika List</h3>

        <a href="{{ route('admin.panjikas.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Panjika
        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    <div class="card shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th width="70">Image</th>

                            <th>Title</th>

                            <th>Slug</th>

                            <th width="80">Serial</th>

                            <th width="100">Status</th>

                            <th width="320">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($panjikas as $panjika)

                        <tr>

                            <td>

                                @if($panjika->featured_image)

                                    <img
                                        src="{{ asset('uploads/panjika/'.$panjika->featured_image) }}"
                                        width="60"
                                        height="60"
                                        style="object-fit:cover;border-radius:6px;">

                                @else

                                    <span class="text-muted">No Image</span>

                                @endif

                            </td>

                            <td>

                                <strong>{{ $panjika->title }}</strong>

                            </td>

                            <td>

                                {{ $panjika->slug }}

                            </td>

                            <td>

                                {{ $panjika->serial }}

                            </td>

                            <td>

                                @if($panjika->status)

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

                                <a
                                    href="{{ route('admin.panjikas.edit',$panjika->id) }}"
                                    class="btn btn-primary btn-sm">

                                    <i class="fas fa-edit"></i>

                                    Edit

                                </a>

<a href="{{ route('admin.panjika.images.index',$panjika->id) }}"
   class="btn btn-info btn-sm">

    <i class="fas fa-images"></i>

    Images

</a>
<a href="{{ route('admin.panjika.months.index',$panjika->id) }}"
   class="btn btn-warning btn-sm">

    <i class="fas fa-calendar"></i>

    Months

</a>

                                <form
                                    action="{{ route('admin.panjikas.destroy',$panjika->id) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure?')">

                                        <i class="fas fa-trash"></i>

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6" class="text-center">

                                No Panjika Found.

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