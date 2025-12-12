<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/home') }}">
            <i class="mdi mdi-speedometer menu-icon"></i>
            <span class="menu-title">Beranda</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/about') }}">
            <i class="mdi mdi-sale menu-icon"></i>
            <span class="menu-title">About</span>
            </a>
        </li>

        <li class="nav-item ">
            <a class="nav-link" data-bs-toggle="collapse" href="#service" 
            aria-expanded="" 
            aria-controls="service">
            <i class="mdi mdi-view-list menu-icon"></i>
            <span class="menu-title">service</span>
            <i class="menu-arrow"></i>
            </a>
            <div class="collapse {{ Request::is('admin/service*') ? 'show':'' }}" id="service">
            <ul class="nav flex-column sub-menu">
                <li class="nav-item"> 
                <a class="nav-link {{ Request::is('admin/service/create') ? 'active':'' }}" href="{{ url('admin/service/create') }}">Add service</a>
                </li>
                <li class="nav-item"> 
                <a class="nav-link {{ Request::is('admin/service') || Request::is('admin/service/*/edit') ? 'active':'' }}" href="{{ url('admin/service') }}">View service</a>
                </li>
            </ul>
            </div>
        </li>
        
        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/project') }}">
            <i class="mdi mdi-sale menu-icon"></i>
            <span class="menu-title">Project</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/team') }}">
            <i class="mdi mdi-sale menu-icon"></i>
            <span class="menu-title">Team</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/setting') }}">
            <i class="mdi mdi-sale menu-icon"></i>
            <span class="menu-title">Setting</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ url('admin/client') }}">
            <i class="mdi mdi-sale menu-icon"></i>
            <span class="menu-title">Client</span>
            </a>
        </li>

        

        
    </ul>
</nav>