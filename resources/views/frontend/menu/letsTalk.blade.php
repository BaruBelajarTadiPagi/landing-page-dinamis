@extends('layouts.index')

@section('content')
    
<!-- content -->
<section id="content">
    <div class="container">
        <div class="row justify-content-center">
            
            @foreach ($settings as $setting)
                
                <div class="col-md-12 text-center">
                    <h1 class="title-contact animasi slide-left">Let’s Talk<br> With Us?</h1>
                    <img class="img-fluid" src="{{ asset('frontend/assets/public/contact us.png')}}" alt="contact us">
                </div>
                <div class="col-md-12 text-center">
                    <div class="letsTalk">
                        <div class="social-talk">
                        <a href="{{ $setting->linkedin }}" class="iconSosmed" title="Linkedin"><i class="fa fa-linkedin"></i></a>
                        <a href="{{ $setting->facebook }}" class="iconSosmed" title="Facebook"><i class="fa fa-envelope"></i></a>
                        <a href="{{ $setting->phone }}" class="iconSosmed" title="Phone"><i class="fa fa-phone"></i></a>
                        <a href="{{ $setting->instagram }}" class="iconSosmed" title="Instagram"><i class="fa fa-instagram"></i></a>
                        <a href="#" class="iconSosmed" title="Download document"><i class="fa fa-download"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <h4>Alamat :</h4>
                    <p>
                        <i class="font-weight-bold">Address 1</i> <br>
                        {{ $setting->address1 }} <br> <br>

                        <i class="font-weight-bold">Address 2</i> <br>
                        {{ $setting->address2 }}

                    </p>
                </div>
                <div class="col-md-4">
                    <h4>Email :</h4>
                    <p>
                        {{ $setting->email1 }} <br>
                        {{ $setting->email2 }} 
                    </p>
                    <h4>Telp :</h4>
                    <p>
                        {{ $setting->phone_admin1 }} <br>
                        {{ $setting->phone_admin2 }} 
                    </p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection