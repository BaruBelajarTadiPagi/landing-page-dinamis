@extends('layouts.index')

@section('content')

    <!-- content -->
    <section id="contentTop">
        <div class="container">
        <div class="row">
            <div class="col-md-4">
            <h1 class="title-about animasi slide-left">Project</h1>
            <img class="img-fluid mb-5 animasi slide-left" src="{{ asset('frontend/assets/public/projectPanah.png')}}" alt="about us"><br>
            <button type="button" class="btn btn-outline-warning w-100"></button>
            </div>
        </div>
        </div>
    </section>

    <section id="contentKedua" style="margin-top:-2px">

        @forelse ($projects as $project)
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                    <h1 class="title-project">{{ $project->title }}</h1>
                    <h3 class="des-project">
                        Deskripsi project <br>
                        {{ $project->title_description }}
                    </h3>
                    </div>
                </div>
            </div>

            <div class="owl-carousel clients owl-theme animasi slide-left">
                @foreach ($project->projectImages as $itemImage)
                    <img src="{{ $itemImage->image }}" class="img-fluid client-logo" alt="project">                
                @endforeach
            </div>
        @empty
            <p>Tidak ada data</p>
        @endforelse
        
    </div>

</section>

@endsection