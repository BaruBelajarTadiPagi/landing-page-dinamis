@extends('layouts.admin')

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Edit Project
                    <a href="{{ url('admin/project') }}" class="btn btn-danger btn-sm text-white float-end">Back | View Project</a>
                </h3>
            </div>
            <div class="card-body">

            <form action="{{ url('admin/project/'.$project->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                    <div class="mb-3">
                        <label for="">Title</label>
                        <input type="text" name="title" value="{{ $project->title }}" class="form-control"/>
                    </div>

                    <div class="mb-3">
                        <label for="">Title Description</label>
                        <input type="text" name="title_description" value="{{ $project->title_description }}" class="form-control"/>
                    </div>

                    {{-- image --}}
                    <div class="mb-3">
                        <label for="">Profil Images</label>
                        <input type="file" name="image[]" multiple class="form-control"/>
                    </div>

                    <div>

                        <div>
                            @if($project->projectImages)
                            <div class="row" id="sortable">
                                @foreach ($project->projectImages as $imageProject)
                                    <div class="col-md-2 text-center sortable_image" id="{{ $imageProject->id }}">
                                        <img src="{{ asset($imageProject->image) }}" style="width: 80px; height: 80px;"
                                            class="me-4 border" alt="Img">
                                        <a href="{{ url('admin/project-image/'.$imageProject->id.'/delete') }}" class="d-block">Remove</a>
                                    </div>
                                @endforeach
                            </div>
                            @else
                                <h5>No Image Added</h5>
                            @endif
                        </div>
                    </div>
                    {{-- image end --}}
                    <button type="submit" class="btn btn-primary text-white float-end">Submit</button>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scriptt')

    <script src = "https://code.jquery.com/jquery-1.10.2.js"></script>
    <script src = "https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>

    <script type="text/javascript">
        $(document).ready(function()
        {
            $( "#sortable" ).sortable({
            update : function(event, ui)
            {
                var photo_id =  new Array();
                $('.sortable_image').each(function ()
                {
                    var id =  $(this).attr('id');
                    // console.log(id);
                    photo_id.push(id);
                    // console.log(photo_id);
                });

                $.ajax({
                    type : "POST",
                    url : "{{ url('admin/project/sortable') }}",
                    data : {
                        "photo_id" : photo_id,
                        "_token" : "{{ csrf_token() }}"
                    },
                    dataType : "json",
                    success: function(data)
                    {

                    },
                    error: function (data)
                    {

                    }
                });
            }
        });
    });
    </script>


@endpush
