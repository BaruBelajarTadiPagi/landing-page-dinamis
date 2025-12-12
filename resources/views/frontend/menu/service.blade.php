@extends('layouts.index')

@section('content')

<!-- content -->
<section id="content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="titleHeader animasi slide-left">..<br>Our Service</div>
            </div>
            <div class="col-md-12 text-center">
                <button type="button" class="btn btn-outline-warning w-100 mb-5"></button>
                <img class="img-fluid mb-5 animasi slide-left" src="{{ asset('frontend/assets/public/serviceTop.png')}}" alt="our service"><br>
            </div>

            {{-- @foreach ($services as $service) --}}
                @foreach($services as $idItem => $item)
                    @if($idItem % 2 == 0)
                        
                        <div class="col-md-5 align-self-center my-lg-4 animasi slide-left">
                            <h1 class="title-project">{{ $item->title }}</h1>
                            <h3 class="des-project">{{ $item->title_description }}</h3>
                        </div>
                        <div class="col-md-7 align-self-center my-lg-4 animasi slide-left">
                            @foreach ($item->serviceImages as $itemImage)
                                <img class="img-fluid" src="{{ $itemImage->image }}" alt="our service">
                            @endforeach
                        </div>
                        
                    @elseif($idItem % 2 == 1)
                        <div class="col-md-7 align-self-center my-lg-4 animasi slide-left">
                            @foreach ($item->serviceImages as $itemImage)
                                <img class="img-fluid" src="{{ $itemImage->image }}" alt="our service">
                            @endforeach
                        </div>
                        <div class="col-md-5 align-self-center my-lg-4 animasi slide-left">
                            <h1 class="title-project">{{ $item->title }}</h1>
                            <h3 class="des-project">Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy nibh euismod tincidunt ut laoreet dolore magna aliquam erat volutpat. Ut wisi enim ad minim veniam,</h3>
                        </div>
                    @else
                        
                    @endif
                @endforeach
            {{-- @endforeach --}}

            {{-- @forelse ($services as $service)
                <!-- service -->
                <div class="col-md-5 align-self-center my-lg-4 animasi slide-left">
                    <h1 class="title-project">{{ $service->title }}</h1>
                    <h3 class="des-project">{{ $service->title_description }}</h3>
                </div>
                <div class="col-md-7 align-self-center my-lg-4 animasi slide-left">
                    @foreach ($service->serviceImages as $itemImage)
                        <img class="img-fluid" src="{{ $itemImage->image }}" alt="our service">
                    @endforeach
                </div>
            @empty
                <div class="card-body">
                    <h2>Tidak ada data</h2>
                </div>
            @endforelse --}}
            
        </div>
    </div>
</section>
    
@endsection