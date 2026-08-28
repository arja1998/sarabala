@extends('admin.layouts.app')

@section('title','FAQs')

@section('page-title','FAQs')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">FAQ List</h5>

        <a href="{{ route('admin.faqs.create') }}" class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add FAQ

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Question</th>

                    <th>Serial</th>

                    <th>Status</th>

                    <th width="180">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($faqs as $faq)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $faq->question }}</td>

                    <td>{{ $faq->serial }}</td>

                    <td>

                        @if($faq->status)

                            <span class="badge bg-success">Active</span>

                        @else

                            <span class="badge bg-danger">Inactive</span>

                        @endif

                    </td>

                    <td>

                        <a href="{{ route('admin.faqs.edit',$faq->id) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('admin.faqs.destroy',$faq->id) }}"
                            method="POST"
                            class="d-inline">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this FAQ?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center">

                        No FAQs Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection