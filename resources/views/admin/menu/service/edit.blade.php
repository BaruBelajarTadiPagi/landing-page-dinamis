@extends('layouts.admin')

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Back
                    <a href="{{ url('admin/service') }}" class="btn btn-primary btn-sm text-white float-end">BACK</a>
                </h3>
            </div>
            <div class="card-body">
                <form action="{{ url('admin/service/'.$service->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        <div class="col-md-12 mb-3">
                            <label>Title Service</label>
                            <input type="text" name="title" class="form-control" value="{{ $service->title }}" />
                            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-12 mb-3">
                            <label>Description</label>
                            <textarea name="title_description" class="form-control" rows="3">{{ $service->title_description }}</textarea>
                            @error('title_description') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        {{-- image --}}
                        <div class="mb-3">
                            <label for="">Service Images</label>
                            <input type="file" name="image[]" multiple class="form-control"/>
                        </div>

                        <div>
                            @if($service->serviceImages)
                            <div class="row" id="sortable">
                                @foreach ($service->serviceImages as $imageService)
                                <div class="col-md-2 sortable_image" id="{{ $imageService->id }}">
                                    <img src="{{ asset($imageService->image) }}" style="width: 80px; height: 80px;" 
                                        class="me-4 border" alt="Img">
                                    <a href="{{ url('admin/service-image/'.$imageService->id.'/delete') }}" class="d-block">Remove</a>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <h5>No Image Added</h5>
                            @endif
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

@push('script')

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
                    url : "{{ url('admin/service/sortable') }}",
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