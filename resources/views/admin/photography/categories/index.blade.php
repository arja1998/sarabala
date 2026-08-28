@extends('admin.layouts.app')

@section('title', 'Photography Categories')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">Photography Categories</h3>
            <p class="text-muted mb-0">
                Manage all photography categories.
            </p>
        </div>

        <a href="{{ route('admin.photography.categories.create') }}"
            class="btn btn-primary">

            <i class="fas fa-plus-circle me-1"></i>

            Add Category

        </a>

    </div>

    @if(session('success'))

    <div class="alert alert-success">

        {{ session('success') }}

    </div>

    @endif

    <div class="card shadow-sm border-0">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">#</th>

                            <th>Category</th>

                            <th>Slug</th>

                            <th>Hero Title</th>

                            <th width="100">Order</th>

                            <th width="100">Status</th>

                            <th width="180" class="text-center">Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($categories as $key => $category)

                        <tr>

                            <td>{{ $key + 1 }}</td>

                            <td>

                                <strong>{{ $category->title }}</strong>

                            </td>

                            <td>

                                <code>{{ $category->slug }}</code>

                            </td>

                            <td>

                                {{ $category->hero_title }}

                            </td>

                            <td>

                                {{ $category->sort_order }}

                            </td>

                            <td>

                                @if($category->status)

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

                                <a href="{{ route('admin.photography.categories.edit',$category->id) }}"
                                    class="btn btn-sm btn-warning">

                                    <i class="fas fa-edit"></i>

                                </a>

                                <a href="{{ route('admin.photography.category-packages.edit', $category) }}"
   class="btn btn-info btn-sm">

    <i class="fas fa-images"></i>

    Packages

</a>

                                <form
                                    action="{{ route('admin.photography.categories.destroy',$category->id) }}"
                                    method="POST"
                                    class="d-inline">

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this category?')">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="7" class="text-center py-5">

                                <h5>No Photography Categories Found</h5>

                                <p class="text-muted">

                                    Click "Add Category" to create one.

                                </p>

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