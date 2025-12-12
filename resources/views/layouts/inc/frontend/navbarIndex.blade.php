<nav class="navbar navbar-expand-md transparent">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img class="img-fluid logo-header" src="{{ asset('frontend/assets/public/logo riils.png')}}" alt="logo riils">
        </a>
        <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarTransparentContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse text-center justify-content-end" id="navbarTransparentContent">
            <ul class="navbar-nav">
            <li class="nav-item mx-1">
                <a class="nav-link align-items-center d-flex" href="{{ url('abouts') }}">About</a>
            </li>
            <li class="nav-item mx-1">
                <a class="nav-link align-items-center d-flex" href="{{ url('projects') }}">Project</a>
            </li>
            <li class="nav-item mx-1">
                <a class="nav-link align-items-center d-flex" href="{{ url('services') }}">Service</a>
            </li>
            <li class="nav-item mx-1">
                <a class="nav-link align-items-center d-flex" href="{{ url('letsTalks') }}">Let’s Talk</a>
            </li>
            </ul>
        </div>
    </div>
</nav>