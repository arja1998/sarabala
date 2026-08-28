@extends('admin.layouts.app')

@section('title', 'Why Choose Us')

@section('page-title', 'Why Choose Us')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">Why Choose Us</h5>

        <a href="{{ route('admin.why-chooses.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Why Choose

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th width="50">#</th>

                    <th width="120">Image</th>

                    <th>Badge</th>

                    <th>Title</th>

                    <th width="150">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($whyChooses as $whyChoose)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>

                        <img src="{{ asset($whyChoose->image) }}"
                            width="100"
                            class="img-thumbnail">

                    </td>

                    <td>{{ $whyChoose->badge }}</td>

                    <td>{{ $whyChoose->title }}</td>

                    <td>

                        <a href="{{ route('admin.why-chooses.edit',$whyChoose->id) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('admin.why-chooses.destroy',$whyChoose->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                onclick="return confirm('Delete this record?')"
                                class="btn btn-danger btn-sm">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center">

                        No Data Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection