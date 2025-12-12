@extends('layouts.admin')

@section('content')
    
    <div class="card">
        <div class="card-header">Setting</div>

        <div class="card-body">
            
            <form action="{{ url('admin/setting/'.$settings->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="">Linked In</label>
                    <input type="text" name="linkedin" value="{{ $settings->linkedin }}" class="form-control"/>
                </div>

                <div class="mb-3">
                    <label for="">Facebook</label>
                    <input type="text" name="facebook" value="{{ $settings->facebook }}" class="form-control"/>
                </div>

                <div class="mb-3">
                    <label for="">Phone</label>
                    <input type="text" name="phone" value="{{ $settings->phone }}" class="form-control"/>
                </div>

                <div class="mb-3">
                    <label for="">Instagram</label>
                    <input type="text" name="instagram" value="{{ $settings->instagram }}" class="form-control"/>
                </div>

                <div class="mb-3">
                    <label for="">Address 1</label>
                    <input type="text" name="address1" value="{{ $settings->address1 }}" class="form-control"/>
                </div>

                <div class="mb-3">
                    <label for="">Address 2</label>
                    <input type="text" name="address2" value="{{ $settings->address2 }}" class="form-control"/>
                </div>

                <div class="mb-3">
                    <label for="">email 1</label>
                    <input type="text" name="email1" value="{{ $settings->email1 }}" class="form-control"/>
                </div>

                <div class="mb-3">
                    <label for="">email 2</label>
                    <input type="text" name="email2" value="{{ $settings->email2 }}" class="form-control"/>
                </div>

                <div class="mb-3">
                    <label for="">phone_admin 1</label>
                    <input type="text" name="phone_admin1" value="{{ $settings->phone_admin1 }}" class="form-control"/>
                </div>

                <div class="mb-3">
                    <label for="">phone_admin 2</label>
                    <input type="text" name="phone_admin2" value="{{ $settings->phone_admin2 }}" class="form-control"/>
                </div>

                <button class="btn btn-success float-end">Save</button>

            </form>

            
        </div>
    </div>

@endsection