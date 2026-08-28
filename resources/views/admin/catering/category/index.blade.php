@extends('admin.layouts.app')

@section('title', 'Catering Categories')

@section('content')

<div class="content-wrapper">

    <section class="content-header">

        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">
                    <h1>Catering Categories</h1>
                </div>

                <div class="col-sm-6 text-right">

                    <a href="{{ route('admin.category.create') }}"
                        class="btn btn-primary">

                        <i class="fas fa-plus"></i> Add Category

                    </a>

                </div>

            </div>

        </div>

    </section>

    <section class="content">

        <div class="container-fluid">

            @if(session('success'))

                <div class="alert alert-success">
                    {{ session('success') }}
                </div>

            @endif

            <div class="card">

                <div class="card-header">

                    <h3 class="card-title">
                        Catering Category List
                    </h3>

                </div>

                <div class="card-body">

                    <table class="table table-bordered table-hover">

                        <thead>

                        <tr>

                            <th width="60">#</th>

                            <th>Title</th>

                            <th>Slug</th>

                            <th width="120">Status</th>

                            <th width="120">Sort</th>

                            <th width="180">Action</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($categories as $category)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $category->title }}</td>

                                <td>{{ $category->slug }}</td>

                                <td>

                                    @if($category->status)

                                        <span>
                                            Active
                                        </span>

                                    @else

                                        <span class="badge badge-danger">
                                            Inactive
                                        </span>

                                    @endif

                                </td>

                                <td>{{ $category->sort_order }}</td>

                                <td>

                                    <a href="{{ route('admin.category.edit', $category) }}"
                                        class="btn btn-sm btn-warning">

                                        <i class="fas fa-edit"></i>

                                    </a>

                                    <form
                                        action="{{ route('admin.category.destroy', $category) }}"
                                        method="POST"
                                        style="display:inline-block"
                                        onsubmit="return confirm('Delete this category?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="btn btn-sm btn-danger">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center">

                                    No categories found.

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection