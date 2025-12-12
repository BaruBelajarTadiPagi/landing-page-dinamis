@extends('layouts.admin')

@section('content')

    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card">
        <div class="card-header">View Team
            <a href="{{ url('admin/team/create') }}" class="float-end btn btn-primary">Create Team</a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <td>Name</td>
                        <td>Position</td>
                        <td>Image</td>
                        <td>Action</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teams as $team)
                        <tr>
                            <td>{{ $team->name }}</td>
                            <td>{{ $team->position }}</td>
                            <td>
                                @foreach ($team->teamImages as $itemImage)
                                    <img src="{{ asset("$itemImage->image") }}" style="width:70px; height:70px" alt="">
                                @endforeach
                            </td>
                            <td>
                                <a href="{{ url('admin/team/'.$team->id.'/edit') }}" class="btn btn-sm btn-success">
                                    <i class="mdi mdi-grease-pencil"></i>
                                </a>
                                <a href="{{ url('admin/team/'.$team->id.'/delete') }}" class="btn btn-sm btn-danger">
                                    <i class="mdi mdi-delete"></i>
                                </a>
                            </td>
                        </tr>    
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Nothing Service</td>
                        </tr>
                    @endforelse
                    
                </tbody>
            </table>
        </div>
    </div>

@endsection