@extends('layouts.admin')

@section('content')
    
    <div class="card">
        <div class="card-header">Setting
            
        </div>

        <div class="card-body">
            <table class="table table-bordered table-stripped">
                @forelse ($settings as $setting)
                    <tr>
                        <td class="bg-info">Linked In</td>
                        <td>{{ $setting->linkedin }}</td>
                    </tr>

                    <tr>
                        <td class="bg-info">Facebook</td>
                        <td>{{ $setting->facebook }}</td>
                    </tr>

                    <tr>
                        <td class="bg-info">Phone</td>
                        <td>{{ $setting->phone }}</td>
                    </tr>

                    <tr>
                        <td class="bg-info">Instagram</td>
                        <td>{{ $setting->instagram }}</td>
                    </tr>

                    <tr>
                        <td class="bg-info">Address 1</td>
                        <td>{{ $setting->address1 }}</td>
                    </tr>

                    <tr>
                        <td class="bg-info">Address 2</td>
                        <td>{{ $setting->address2 }}</td>
                    </tr>

                    <tr>
                        <td class="bg-info">Email 1</td>
                        <td>{{ $setting->email1 }}</td>
                    </tr>

                    <tr>
                        <td class="bg-info">Email 2</td>
                        <td>{{ $setting->email2 }}</td>
                    </tr>

                    <tr>
                        <td class="bg-info">Phone Admin 1</td>
                        <td>{{ $setting->phone_admin1 }}</td>
                    </tr>

                    <tr>
                        <td class="bg-info">Phone Admin 2</td>
                        <td>{{ $setting->phone_admin2 }}</td>
                    </tr>

                    <a href="{{ url('/admin/setting/'.$setting->id.'/edit') }}" class="btn btn-primary m-1 float-end" >edit setting</a>
                @empty
                    <tr>
                        <td>Kosong</td>
                    </tr>
                @endforelse
            </table>
        </div>
    </div>

@endsection