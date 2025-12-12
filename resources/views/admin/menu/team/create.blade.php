@extends('layouts.admin')

@section('content')
    
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Add Products
                    <a href="{{ url('admin/team') }}" class="btn btn-danger btn-sm text-white float-end">Back | View Team</a>
                </h3>
            </div>
            <div class="card-body">

            <form action="{{ url('admin/team') }}" method="POST" enctype="multipart/form-data">
                @csrf

                    <div class="mb-3">
                        <label for="">Name</label>
                        <input type="text" name="name" class="form-control"/>
                    </div>

                    <div class="mb-3">
                        <label for="">Position</label>
                        <input type="text" name="position" class="form-control"/>
                    </div>


                    {{-- image --}}
                    <div class="mb-3">
                        <label for="">Profil Images</label>
                        <input type="file" name="image[]" multiple class="form-control"/>
                    </div>
                    {{-- image end --}}

                    <button type="submit" class="btn btn-primary text-white float-end   ">Submit</button>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection