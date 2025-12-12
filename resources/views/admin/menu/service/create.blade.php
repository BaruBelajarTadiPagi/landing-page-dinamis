@extends('layouts.admin')

@section('content')

<div class="row">
    <div class="col-md-12">
        
        @if (session('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3>Add Service
                    <a href="{{ url('admin/service') }}" class="btn btn-primary btn-sm text-white float-end">BACK | View Service</a>
                </h3>
            </div>
            <div class="card-body">
                <form action="{{ url('admin/service') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row">

                        <div class="col-md-12 mb-3">
                            <label>Title Service</label>
                            <input type="text" name="title" class="form-control" value="Service" />
                            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label>Description</label>
                            <textarea name="title_description" class="form-control" rows="3"></textarea>
                            @error('title_description') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        {{-- image --}}
                        <div class="mb-3">
                            <label for="">Service Images</label>
                            <input type="file" name="image[]" multiple class="form-control"/>
                        </div>
                        {{-- image end --}}

                        <div class="col-md-12 mb-3">
                            <button type="submit" class="btn btn-primary float-end">Save</button>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection