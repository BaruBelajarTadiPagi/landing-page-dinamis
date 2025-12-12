@extends('layouts.admin')

@section('content')
    
    <div class="card">
        <div class="card-header">Add Home
            <a href="{{ url('admin/home') }}" class="btn btn-primary float-end">Back | View Home</a>
        </div>

        <div class="card-body">

            <form action="{{ url('admin/home/'.$home->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-12 mb-3">
                        <label>Title Home</label>
                        <input type="text" name="title" class="form-control" value="{{ $home->title }}"  />
                        @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Description</label>
                        <textarea name="title_description" class="form-control" rows="3">{{ $home->title_description }} </textarea>
                        @error('title_description') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label>Youtube</label>
                        <input type="text" name="youtube" class="form-control"  value="{{ $home->youtube }}"/>
                        @error('youtube') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    {{-- image --}}
                    <div class="mb-3">
                        <label for="">Images Client</label>
                        <input type="file" name="image[]" class="form-control"/>
                    </div>
                    {{-- image end --}}

                    <div>
                        <div>
                            @if($home->homeImages)
                            <div class="row" id="sortable">
                                @foreach ($home->homeImages as $imageHome)
                                    <div class="col-md-2 sortable_image" id="{{ $imageHome->id }}">
                                        <img src="{{ asset($imageHome->image) }}" style="width: 80px; height: 80px;" 
                                            class="me-4 border" alt="Img">
                                        <a href="{{ url('admin/home-image/'.$imageHome->id.'/delete') }}" class="d-block">Remove</a>
                                    </div>
                                @endforeach
                            </div>
                            @else
                                <h5>No Image Added</h5>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <button type="submit" class="btn btn-primary float-end">Save</button>
                    </div>

                </div>
            </form>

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
