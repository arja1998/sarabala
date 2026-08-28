@extends('admin.layouts.app')

@section('content')

<div class="container-fluid">

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h4>

                Gallery Images

            </h4>

            <a href="{{ route('admin.admin.florist.images.create',$service->id) }}"
               class="btn btn-primary">

                Add Images

            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th width="80">

                            ID

                        </th>

                        <th>

                            Image

                        </th>

                        <th width="100">

                            Serial

                        </th>

                        <th width="100">

                            Status

                        </th>

                        <th width="220">

                            Action

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($images as $image)

                    <tr>

                        <td>

                            {{ $image->id }}

                        </td>

                        <td>

                            <img src="{{ asset('uploads/florist/'.$image->image) }}"
                                 width="120">

                        </td>

                        <td>

                            {{ $image->serial }}

                        </td>

                        <td>

                            {{ $image->status ? 'Active' : 'Inactive' }}

                        </td>

                        <td>

                            <a href="{{ route('admin.admin.florist.images.edit',[$service->id,$image->id]) }}"
                               class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <form action="{{ route('admin.admin.florist.images.destroy',[$service->id,$image->id]) }}"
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

                            No Images Found

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection