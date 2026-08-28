@extends('admin.layouts.app')

@section('title','Panjika Months')

@section('page-title','Panjika Months')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            Months - {{ $panjika->title }}
        </h5>

        <a href="{{ route('admin.panjikas.index') }}"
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

        <form action="{{ route('admin.panjika.months.store',$panjika->id) }}"
              method="POST">

            @csrf

            <div class="row">

                <div class="col-md-5">

                    <input type="text"
                           name="title"
                           class="form-control"
                           placeholder="Month Name (Example: January 2026)"
                           required>

                </div>

                <div class="col-md-2">

                    <input type="number"
                           name="serial"
                           value="1"
                           class="form-control">

                </div>

                <div class="col-md-2">

                    <select name="status"
                            class="form-select">

                        <option value="1">
                            Active
                        </option>

                        <option value="0">
                            Inactive
                        </option>

                    </select>

                </div>

                <div class="col-md-3">

                    <button class="btn btn-primary w-100">

                        <i class="fas fa-plus"></i>

                        Add Month

                    </button>

                </div>

            </div>

        </form>

        <hr>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>

                        <th width="60">#</th>

                        <th>Month</th>

                        <th width="80">Serial</th>

                        <th width="90">Status</th>

                        <th width="320">Action</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($months as $month)

                    <tr>

                        <form action="{{ route('admin.panjika.months.update',[$panjika->id,$month->id]) }}"
                              method="POST">

                            @csrf

                            @method('PUT')

                            <td>

                                {{ $loop->iteration }}

                            </td>

                            <td>

                                <input type="text"
                                       name="title"
                                       value="{{ $month->title }}"
                                       class="form-control">

                            </td>

                            <td>

                                <input type="number"
                                       name="serial"
                                       value="{{ $month->serial }}"
                                       class="form-control">

                            </td>

                            <td>

                                <select name="status"
                                        class="form-select">

                                    <option value="1" {{ $month->status ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0" {{ !$month->status ? 'selected' : '' }}>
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

<a href="{{ route('admin.panjika.month.items.index',[$panjika->id,$month->id]) }}"
   class="btn btn-info btn-sm">

    <i class="fas fa-calendar-check"></i>

    Muhurat

</a>

                        <form action="{{ route('admin.panjika.months.destroy',[$panjika->id,$month->id]) }}"
                              method="POST"
                              class="d-inline">

                            @csrf

                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete this month?')">

                                <i class="fas fa-trash"></i>

                                Delete

                            </button>

                        </form>

                            </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5" class="text-center">

                            No Month Found.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection