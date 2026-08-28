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

            <h4 class="mb-0">

                Florist Services

            </h4>

            <a href="{{ route('admin.florist-services.create') }}"
               class="btn btn-primary">

                Add New Service

            </a>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>

                    <tr>

                        <th width="60">

                            ID

                        </th>

                        <th width="100">

                            Image

                        </th>

                        <th>

                            Title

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

                    @forelse($services as $service)

                        <tr>

                            <td>

                                {{ $service->id }}

                            </td>

                            <td>

                                @if($service->image)

                                    <img src="{{ asset('uploads/florist/'.$service->image) }}"
                                         width="80">

                                @endif

                            </td>

                            <td>

                                {{ $service->title }}

                            </td>

                            <td>

                                {{ $service->serial }}

                            </td>

                            <td>

                                @if($service->status)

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

                                <a href="{{ route('admin.florist-services.edit',$service->id) }}"
                                   class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <a href="{{ route('admin.admin.florist.images.index',$service->id) }}"
                                   class="btn btn-info btn-sm">

                                    Gallery

                                </a>

                                <form action="{{ route('admin.florist-services.destroy',$service->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf

                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Delete this service?')">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="text-center">

                                No services found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection