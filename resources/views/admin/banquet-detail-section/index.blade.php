@extends('admin.layouts.app')

@section('title','Other Details')

@section('page-title',$banquetPage->title.' Details')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5>{{ $banquetPage->title }} Details</h5>

        <a href="{{ route('admin.detail-sections.create',$banquetPage->id) }}"
            class="btn btn-primary">

            <i class="bi bi-plus-circle"></i>

            Add Section

        </a>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        <table class="table table-bordered align-middle">

            <thead>

                <tr>

                    <th>#</th>

                    <th>Title</th>

                    <th>Serial</th>

                    <th>Status</th>

                    <th width="250">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($sections as $section)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $section->title }}</td>

                    <td>{{ $section->serial }}</td>

                    <td>

                        @if($section->status)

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

                       <a href="{{ route('admin.detail-items.index',$section->id) }}"
                        class="btn btn-info btn-sm">

                        <i class="bi bi-list-ul"></i>

                        </a>

                        <a href="{{ route('admin.detail-sections.edit',[$banquetPage->id,$section->id]) }}"
                            class="btn btn-warning btn-sm">

                            <i class="bi bi-pencil"></i>

                        </a>

                        <form action="{{ route('admin.detail-sections.destroy',[$banquetPage->id,$section->id]) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete Section?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5"
                        class="text-center">

                        No Sections Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection