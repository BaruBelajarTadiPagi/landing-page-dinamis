@extends('layouts.admin')

@section('content')

    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card">
        <div class="card-header">View Client
            <a href="{{ url('admin/client/create') }}" class="float-end btn btn-primary">Create client</a>
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <td>Name Client / Brand</td>
                        <td>Image</td>
                        <td>Action</td>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($clients as $client)
                        <tr>
                            <td>{{ $client->name }}</td>
                            <td>
                                @foreach ($client->clientImages as $item)
                                    <img src="{{ asset("$item->image") }}" style="width:70px; height:70px" alt="">
                                @endforeach
                            </td>
                            <td>
                                <a href="{{ url('admin/client/'.$client->id.'/edit') }}" class="btn btn-sm btn-success">
                                    <i class="mdi mdi-grease-pencil"></i>
                                </a>
                                <a href="{{ url('admin/client/'.$client->id.'/delete') }}" class="btn btn-sm btn-danger">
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