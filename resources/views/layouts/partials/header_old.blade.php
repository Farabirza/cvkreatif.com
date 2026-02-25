<style>
    #navbar { padding: 12px; }
    .nav-item { margin-left: 6px; }
    #user-img { width: 40px; margin-right: 14px; }
</style>

<div id="section-navbar">
    <nav id="navbar" class="navbar fixed-top navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a href="/home" class="navbar-brand">Sprachschule Mitra Leipzig</a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav">
                    @if(Auth::user()->role != 'user')
                    <!-- <a href="/dashboard" class="nav-item nav-link">Admin Dashboard</a> -->
                    <li class="nav-item dropdown">
                        <a href="#" role="button" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Admin &nbsp;</a>
                        <ul class="dropdown-menu">
                            <li><a href="/dashboard" class="dropdown-item">Dashboard</a></li>
                            <li><a href="/statistics" class="dropdown-item">Statistics</a></li>
                        </ul>
                    </li>
                    @endif
                    <a href="/ @if(Route::is('index')) #section-news @endif" class="nav-item nav-link disabled">News</a>
                    <a href="/assignments" class="nav-item nav-link">Assignments</a>
                    <a href="/calendar" class="nav-item nav-link">Calendar</a>
                    <a href="/report" class="nav-item nav-link">Report</a>
                </div>
                <div class="navbar-nav ms-auto">
                    @auth
                    
                        <div class="dropdown nav-item d-flex vertical-center text-light">
                            <a href="/profile"><img src="{{ asset('/img/profiles/'.Auth::user()->profile->image) }}" id="user-img" alt="" class="img-fluid rounded-circle">
                            <span class="mr-8">{{ Auth::user()->profile->first_name }} {{ Auth::user()->profile->last_name }}</span></a>
                            <i id="user-icon" class='bx bx-chevron-down' type="button" id="user-menu" data-bs-toggle="dropdown" aria-expanded="false"></i>
                            <ul class="dropdown-menu" aria-labelledby="user-menu">
                                <li><a class="dropdown-item" href="/profile">Profile</a></li>
                                <li><a class="dropdown-item" href="/logout">Logout</a></li>
                            </ul>
                        </div>
                    @endauth
                    @guest
                        <a href="/login" class="nav-item nav-link">Login</a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>
</div>