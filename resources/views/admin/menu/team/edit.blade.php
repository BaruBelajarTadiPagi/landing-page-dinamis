@extends('layouts.admin')

@section('content')
    
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3>Edit Team
                    <a href="{{ url('admin/team') }}" class="btn btn-danger btn-sm text-white float-end">Back | View Team</a>
                </h3>
            </div>
            <div class="card-body">

            <form action="{{ url('admin/team/'.$team->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                    <div class="mb-3">
                        <label for="">Name</label>
                        <input type="text" name="name" value="{{ $team->name }}" class="form-control"/>
                    </div>

                    <div class="mb-3">
                        <label for="">Position</label>
                        <input type="text" name="position" value="{{ $team->position }}" class="form-control"/>
                    </div>


                    {{-- image --}}
                    <div class="mb-3">
                        <label for="">Profil Images</label>
                        <input type="file" name="image[]" multiple class="form-control"/>
                    </div>

                    <div>
                        @if($team->teamImages)
                        <div class="row">
                            @foreach ($team->teamImages as $imageTeam)
                            <div class="col-md-2">
                                <img src="{{ asset($imageTeam->image) }}" style="width: 80px; height: 80px;" 
                                    class="me-4 border" alt="Img">
                                <a href="{{ url('admin/team-image/'.$imageTeam->id.'/delete') }}" class="d-block">Remove</a>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <h5>No Image Added</h5>
                        @endif
                    </div>
                    {{-- image end --}}

                    <button type="submit" class="btn btn-primary text-white float-end   ">Submit</button>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection