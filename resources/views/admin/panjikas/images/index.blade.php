@extends('admin.layouts.app')

@section('title','Panjika Images')

@section('page-title','Panjika Images')

@section('content')

<div class="card card-dark">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            Images - {{ $panjika->title }}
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

        <form action="{{ route('admin.panjika.images.store',$panjika->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                <div class="col-md-10">

                    <input type="file"
                           name="images[]"
                           class="form-control"
                           multiple
                           required>

                </div>

                <div class="col-md-2">

                    <button class="btn btn-primary w-100">

                        <i class="fas fa-upload"></i>

                        Upload

                    </button>

                </div>

            </div>

        </form>

        <hr>

        <div class="row">

            @forelse($images as $image)

                <div class="col-md-3 mb-4">

                    <div class="card h-100 shadow-sm">

                        <img src="{{ asset('uploads/panjika/'.$image->image) }}"
                             class="card-img-top"
                             style="height:220px;object-fit:cover;">

                        <div class="card-body text-center">

                            <form action="{{ route('admin.panjika.images.destroy',[$panjika->id,$image->id]) }}"
                                  method="POST">

                                @csrf

                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this image?')">

                                    <i class="fas fa-trash"></i>

                                    Delete

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="alert alert-info text-center">

                        No images uploaded yet.

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</div>

@endsection