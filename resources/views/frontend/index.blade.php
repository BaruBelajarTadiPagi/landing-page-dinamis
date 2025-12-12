@extends('layouts.index')

@section('content')
    
    <!-- content -->
    <section id="contentTop">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7 align-self-center">
                    @forelse ($homes as $home)
                        <div class="titleHeader">.. <br> {{ $home->title }}</div>
                        <button type="button" class="btn btn-outline-warning btnTitleHeader"></button>
                    @empty
                    <div class="titleHeader">.. <br> Let's Make <br> it Reals aditya brian</div>
                    <button type="button" class="btn btn-outline-warning btnTitleHeader"></button>
                    @endforelse
                </div>
                <div class="col-md-4 align-self-center">
                    <button type="button" class="btn btn-warning btnRightHeader" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-play-circle"></i></button>
                    <div class="desHeader text-center mt-3">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore</div>

                    <!-- Modal -->
                    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body">
                                @foreach ($homes as $home)
                                    <iframe width="100%" height="401" src="{{ $home->youtube }}" title="Showreel Saestu Creative" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                @endforeach
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <!-- service -->
                    <div class="serviceBlackHome">
                        @forelse ($homes as $home)
                            @foreach ($home->homeImages as $itemImage)
                                <img class="img-fluid" src="{{ $itemImage->image }}" alt="home about us">
                            @endforeach
                        @empty
                            <img class="img-fluid" src="{{ asset('assets/none.jpg') }}" alt="home about us">
                        @endforelse
                        
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="owl-carousel makeItReal owl-theme animasi slide-left" style="background-color:#06120c">
        <img src="{{ asset('frontend/assets/public/homeSectionHitamLow.jpg') }}" class="img-fluid client-logo" alt="project">
        <img src="{{ asset('frontend/assets/public/homeSectionHitamLow.jpg') }}" class="img-fluid client-logo" alt="let's make it real">
        <img src="{{ asset('frontend/assets/public/homeSectionHitamLow.jpg') }}" class="img-fluid client-logo" alt="let's make it real">
        <img src="{{ asset('frontend/assets/public/homeSectionHitamLow.jpg') }}" class="img-fluid client-logo" alt="let's make it real">
        <img src="{{ asset('frontend/assets/public/homeSectionHitamLow.jpg') }}" class="img-fluid client-logo" alt="let's make it real">
        <img src="{{ asset('frontend/assets/public/homeSectionHitamLow.jpg') }}" class="img-fluid client-logo" alt="let's make it real">
    </div>

    <section id="contentKedua">
        <!-- <img class="img-fluid" src="assets/public/homeSectionHitam.jpg" alt="home section hitam"> -->
        <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">

            <!-- service -->
            <div class="serviceHome">
                <div class="panel-group accordionServiceHome " id="accordion2" role="tablist" aria-multiselectable="true">
                    @foreach ($services as $service)
                        <div class="panel panel-default">
            
                            {{-- awal --}}
                            <div class="panel-heading" role="tab" id="headingOne{{$service->id}}">
                                <h4 class="panel-title">
                                    <a role="button" data-toggle="collapse" data-parent="#accordion2" href="#collapseAdvantages1{{$service->id}}" aria-expanded="true" aria-controls="collapseOne{{$service->id}}">{{ $service->title }}
                                        <img class="img-fluid gambarDropdown" src="{{ asset('frontend/assets/public/dropdown.png')}}" alt="dropdown home">
                                    </a>
                                </h4>
                            </div>
                            <div id="collapseAdvantages1{{$service->id}}" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne{{$service->id}}">
                                <div class="panel-body">
                                    {{ $service->title_description }}
                                </div>
                            </div>
                        </div>
                        {{-- penutup --}}
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- descriptions -->
            <div class="desHome">
                <p>
                    {{ $home->title_description }}
                </p>
            </div>

            <!-- client -->
            <div class="clientHome">
                <h1>CLIENT .</h1>
                <div class="row justify-content-center text-center">
                    <div class="col-md-1 d-none d-lg-block"></div>
                    
                    @forelse ($clients as $client)
                        <div class="col-md-2 col-6">
                            @foreach ($client->clientImages as $itemImage)
                                
                            @endforeach
                            <img class="img-fluid animasi slide-left" src="{{ $itemImage->image }}" alt="klien riils">
                        </div>
                    @empty
                        
                    @endforelse

                </div>
            </div>
            <!-- contact -->
            <div class="contactHome">
                <div class="title_lines">
                <img class="img-fluid" src="{{ asset('frontend/assets/public/bunga.png')}}" alt="bunga">
                </div>
                <h1 class="text-center">Let’s Talk<br> With Us?</h1>
                <div class="social-talk text-center">
                <a href="#" class="iconSosmed" title="Linkedin"><i class="fa fa-linkedin"></i></a>
                <a href="#" class="iconSosmed" title="Facebook"><i class="fa fa-envelope"></i></a>
                <a href="#" class="iconSosmed" title="Phone"><i class="fa fa-phone"></i></a>
                <a href="#" class="iconSosmed" title="Instagram"><i class="fa fa-instagram"></i></a>
                <a href="#" class="iconSosmed" title="Download document"><i class="fa fa-download"></i></a>
                </div>
            </div>
            </div>
        </div>
        </div>
    </section>

@endsection