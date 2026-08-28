@extends('admin.layouts.app')

@section('title','Muhurat Items')

@section('page-title','Muhurat Items')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">

            {{ $panjika->title }} /
            {{ $month->title }}

        </h5>

        <a href="{{ route('admin.panjika.months.index',$panjika->id) }}"
           class="btn btn-secondary btn-sm">

            <i class="fas fa-arrow-left"></i>

            Back

        </a>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

        @if ($errors->any())

            <div class="alert alert-danger">

                <ul class="mb-0">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <form action="{{ route('admin.panjika.month.items.store',[$panjika->id,$month->id]) }}"
              method="POST">

            @csrf

            <div class="row">

                <div class="col-md-2">

                    <input type="text"
                           name="date"
                           class="form-control"
                           placeholder="Date"
                           required>

                </div>

                <div class="col-md-2">

                    <input type="text"
                           name="day"
                           class="form-control"
                           placeholder="Day"
                           required>

                </div>

                <div class="col-md-3">

                    <input type="text"
                           name="time"
                           class="form-control"
                           placeholder="Time"
                           required>

                </div>

                <div class="col-md-3">

                    <input type="text"
                           name="description"
                           class="form-control"
                           placeholder="Description">

                </div>

                <div class="col-md-1">

                    <input type="number"
                           name="serial"
                           class="form-control"
                           value="1">

                </div>

                <div class="col-md-1">

                    <select name="status"
                            class="form-select">

                        <option value="1">Active</option>

                        <option value="0">Inactive</option>

                    </select>

                </div>

            </div>

            <button class="btn btn-primary mt-3">

                <i class="fas fa-plus"></i>

                Add Muhurat

            </button>

        </form>

        <hr>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                <tr>

                    <th>#</th>

                    <th>Date</th>

                    <th>Day</th>

                    <th>Time</th>

                    <th>Description</th>

                    <th>Serial</th>

                    <th>Status</th>

                    <th width="220">

                        Action

                    </th>

                </tr>

                </thead>

                <tbody>

                @forelse($items as $item)

                    <tr>

                        <form action="{{ route('admin.panjika.month.items.update',[$panjika->id,$month->id,$item->id]) }}"
                              method="POST">

                            @csrf

                            @method('PUT')

                            <td>

                                {{ $loop->iteration }}

                            </td>

                            <td>

                                <input type="text"
                                       name="date"
                                       value="{{ $item->date }}"
                                       class="form-control">

                            </td>

                            <td>

                                <input type="text"
                                       name="day"
                                       value="{{ $item->day }}"
                                       class="form-control">

                            </td>

                            <td>

                                <input type="text"
                                       name="time"
                                       value="{{ $item->time }}"
                                       class="form-control">

                            </td>

                            <td>

                                <input type="text"
                                       name="description"
                                       value="{{ $item->description }}"
                                       class="form-control">

                            </td>

                            <td>

                                <input type="number"
                                       name="serial"
                                       value="{{ $item->serial }}"
                                       class="form-control">

                            </td>

                            <td>

                                <select name="status"
                                        class="form-select">

                                    <option value="1" {{ $item->status ? 'selected' : '' }}>

                                        Active

                                    </option>

                                    <option value="0" {{ !$item->status ? 'selected' : '' }}>

                                        Inactive

                                    </option>

                                </select>

                            </td>

                            <td>

                                <button class="btn btn-success btn-sm">

                                    <i class="fas fa-save"></i>

                                    Update

                                </button>

                        </form>

                        <form action="{{ route('admin.panjika.month.items.destroy',[$panjika->id,$month->id,$item->id]) }}"
                              method="POST"
                              class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this Muhurat?')">

                                <i class="fas fa-trash"></i>

                                Delete

                            </button>

                        </form>

                            </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8"
                            class="text-center">

                            No Muhurat Found.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection