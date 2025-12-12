@extends('layouts.admin')

@section('content')
    
    <div class="card">
        <div class="card-header">Add Home
            <a href="{{ url('admin/home') }}" class="btn btn-primary float-end">Back | View Home</a>
        </div>

        <div class="card-body">

            <form action="{{ url('admin/home') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">

                    <div class="col-md-12 mb-3">
                        <label>Title Home</label>
                        <input type="text" name="title" class="form-control"  />
                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Description</label>
                        <textarea name="title_description" class="form-control" rows="3"></textarea>
                        @error('title_description') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Youtube</label>
                        <input type="text" name="youtube" class="form-control" />
                        @error('youtube') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- image --}}
                    <div class="mb-3">
                        <label for="">Images Client</label>
                        <input type="file" name="image[]" class="form-control"/>
                    </div>
                    {{-- image end --}}

                    <div class="col-md-12 mb-3">
                        <button type="submit" class="btn btn-primary float-end">Save</button>
                    </div>

                </div>
            </form>

        </div>
    </div>

@endsection