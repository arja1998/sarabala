@extends('admin.layouts.app')

@section('title','Package Items')

@section('content')

<div class="card">

    <div class="card-header d-flex justify-content-between">

        <h5>{{ $package->title }}</h5>

        <a href="{{ route('admin.package-items.create',$package->id) }}"
            class="btn btn-primary">

            Add Item

        </a>

        


        

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

            <tr>

                <th>Duration</th>

                <th>Kitchen Entry</th>

                <th>Price</th>

                <th>Serial</th>

                <th>Status</th>

                <th>Action</th>

            </tr>

            </thead>

            <tbody>

            @foreach($items as $item)

            <tr>

                <td>{{ $item->duration }}</td>

                <td>{{ $item->kitchen_entry }}</td>

                <td>₹{{ number_format($item->price) }}</td>

                <td>{{ $item->serial }}</td>

                <td>

                    {{ $item->status ? 'Active' : 'Inactive' }}

                </td>

                <td>

                    <a href="{{ route('admin.package-items.edit',[$package->id,$item->id]) }}"
                        class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form
                        action="{{ route('admin.package-items.destroy',[$package->id,$item->id]) }}"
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

            @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection