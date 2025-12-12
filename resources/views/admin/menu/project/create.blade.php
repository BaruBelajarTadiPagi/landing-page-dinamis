@extends('layouts.admin')

@section('content')
    
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Add Project
                    <a href="{{ url('admin/project') }}" class="btn btn-danger btn-sm text-white float-end">Back | View Project</a>
                </h3>
            </div>
            <div class="card-body">

            <form action="{{ url('admin/project') }}" method="POST" enctype="multipart/form-data">
                @csrf

                    <div class="mb-3">
                        <label for="">Title</label>
                        <input type="text" name="title" class="form-control"/>
                    </div>

                    <div class="mb-3">
                        <label for="">Title Description</label>
                        <input type="text" name="title_description" class="form-control"/>
                    </div>


                    {{-- image --}}
                    <div class="mb-3">
                        <label for="">Profil Images</label>
                        <input type="file" name="image[]" multiple class="form-control"/>
                    </div>
                    {{-- image end --}}

                    <button type="submit" class="btn btn-primary text-white float-end">Submit</button>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('script')
    <script type="text/javascript">
        $(document).ready(function(){
        $( "#sortable" ).sortable();
    });
    </script>
@endpush