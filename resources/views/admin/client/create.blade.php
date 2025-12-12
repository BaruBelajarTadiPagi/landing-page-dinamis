@extends('layouts.admin')

@section('content')
    
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Add Client
                    <a href="{{ url('admin/client') }}" class="btn btn-danger btn-sm text-white float-end">Back | View Client</a>
                </h3>
            </div>
            <div class="card-body">

            <form action="{{ url('admin/client') }}" method="POST" enctype="multipart/form-data">
                @csrf

                    <div class="mb-3">
                        <label for="">Name Brand / Client</label>
                        <input type="text" name="name" class="form-control"/>
                    </div>


                    {{-- image --}}
                    <div class="mb-3">
                        <label for="">Image </label>
                        <input type="file" name="image[]" class="form-control"/>
                    </div>
                    {{-- image end --}}

                    <button type="submit" class="btn btn-primary text-white float-end">Submit</button>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection
