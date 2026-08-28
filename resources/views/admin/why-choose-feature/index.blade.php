@extends('admin.layouts.app')

@section('title', 'Why Choose Features')

@section('page-title', 'Why Choose Features')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Why Choose Features</h5>

        <a href="{{ route('admin.why-choose-features.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Feature

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th width="60">#</th>

                    <th>Title</th>

                    <th>Description</th>

                    <th width="80">Serial</th>

                    <th width="100">Status</th>

                    <th width="150">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($features as $feature)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $feature->title }}</td>

                    <td>{{ Str::limit($feature->description,80) }}</td>

                    <td>{{ $feature->serial }}</td>

                    <td>

                        {{ $feature->status ? 'Active' : 'Inactive' }}

                    </td>

                    <td>

                        <a href="{{ route('admin.why-choose-features.edit',$feature->id) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('admin.why-choose-features.destroy',$feature->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                type="submit"
                                onclick="return confirm('Delete this feature?')"
                                class="btn btn-danger btn-sm">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="text-center">

                        No Features Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection