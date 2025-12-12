@extends('layouts.index')

@section('content')
    
<!-- content -->
<section id="content">
    <div class="container">
        <div class="row justify-content-center">
            
            @foreach ($abouts as $itemAbout)
                <div class="col-md-12 text-center">
                    <h1 class="title-about animasi slide-left">{{ $itemAbout->title }}</h1>
                    <img class="img-fluid mb-5 animasi slide-left" src="{{ asset('frontend/assets/public/aboutUsTop.png')}}" alt="about us">
                    <p class="text-left mb-5 animasi slide-left">{{ $itemAbout->description }}</p>
                </div>
                <div class="col-md-4 my-5">
                    <button type="button" class="btn btn-warning btnRightHeader animasi slide-left" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-play-circle"></i></button>
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <iframe width="100%" height="401" src="{{ $itemAbout->youtube }}" title="Showreel Saestu Creative" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="col-md-12 text-center">
                <h1 class="title-about my-5 animasi slide-left">OUR TEAM</h1>
            </div>
            @foreach ($teams as $team)
                <div class="col-lg-3 col-md-4 col-6 text-center my-4">
                    @foreach ($team->teamImages as $itemImage)
                        <img class="img-fluid imgAbout animasi slide-left" src="{{ $itemImage->image }}" alt="team riils">
                    @endforeach
                    <h3 class="name-about pt-3 animasi slide-left">{{ $team->name }}</h3>
                    <h3 class="job-about animasi slide-left">{{ $team->position }}</h3>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection