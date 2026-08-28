@extends('admin.layouts.app')

@section('title','Detail Items')

@section('page-title',$section->title)

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between">

        <h5>{{ $section->title }}</h5>

        <a href="{{ route('admin.detail-items.create',$section->id) }}"
            class="btn btn-primary">

            Add Item

        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>

                    <th>Title</th>

                    <th>Value</th>

                    <th>Serial</th>

                    <th>Status</th>

                    <th width="180">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($items as $item)

                <tr>

                    <td>{{ $item->title }}</td>

                    <td>{{ $item->value }}</td>

                    <td>{{ $item->serial }}</td>

                    <td>

                        {{ $item->status ? 'Active' : 'Inactive' }}

                    </td>

                    <td>

                        <a href="{{ route('admin.detail-items.edit',[$section->id,$item->id]) }}"
                            class="btn btn-warning btn-sm">

                            Edit

                        </a>

                        <form action="{{ route('admin.detail-items.destroy',[$section->id,$item->id]) }}"
                            method="POST"
                            class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">

                                Delete

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5"
                        class="text-center">

                        No Items Found

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection