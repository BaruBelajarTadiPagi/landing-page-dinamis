@extends('layouts.admin')

@section('content')
    
<div class="row">
    <div class="col-md-12 grid-margin">
        @if(session('message'))
            <h2 class="alert alert-success">{{ session('message') }},</h2>
        @endif

        <div class="card">
            <div class="card-header">
                Home
                
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <td>Title</td>
                            <td>Title Description</td>
                            <td>Youtube</td>
                            <td>Logo Client</td>
                            <td>Action</td>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($homes as $itemHome)
                        <tr>
                            <td>{{ $itemHome->title }}</td>
                            <td>{{ $itemHome->title_description }}</td>
                            <td>{{ $itemHome->youtube }}</td>

                            <td>
                                @foreach ($itemHome->homeImages as $images)
                                    <img src="{{ asset("$images->image") }}" style="width:70px; height:70px" alt=""/>
                                @endforeach
                            </td>       

                            <td>
                                <a href="{{ url('admin/home/'.$itemHome->id.'/edit') }}" class="btn btn-sm btn-success">
                                    <i class="mdi mdi-grease-pencil"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <a href="{{ url('admin/home/create') }}" class="btn btn-success float-end">Add</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>  
            </div>
        </div>

            
        </div>
    </div>
</div>

@endsection
