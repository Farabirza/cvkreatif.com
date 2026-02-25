<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="csrf-token" content="{{ csrf_token() }}">

<meta name="description" content="cvkreatif.com" />
<meta name="keywords" lan="en" content="blank, laravel, template" />
<meta property="og:type" content="laravel app" />
<meta property="og:title" content="cvkreatif.com" />
<meta property="og:description" content="Buat halaman portofolio kamu di sini, gratis!" />
<meta property="og:url" content="https://www.cvkreatif.com/" />
<meta property="og:site_name" content="www.cvkreatif.com" />
<meta property="og:image" content="{{ asset('img/bg/office-1.jpg') }}" />
<meta property="og:image:type" content="image/jpg" />
<meta property="og:image:width" content="1366" />
<meta property="og:image:height" content="768" />

<meta name="twitter:image" content="{{ asset('img/bg/office-1.jpg') }}">

<!-- Vendor JS Files -->
<script src="{{ asset('/vendor/jquery/jquery-3.6.0.min.js') }}"></script>

<!-- Favicons -->
<link href="{{ asset('/img/logo/logo.png') }}" rel="icon">
<link href="{{ asset('/img/logo/logo.png') }}" rel="apple-touch-icon">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

<!-- Vendor CSS Files -->
<link href="{{ asset('/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ asset('/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
<link href="{{ asset('/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
<link href="{{ asset('/vendor/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet">
<link href="{{ asset('/vendor/toastr/toastr.min.css') }}" rel="stylesheet">

<!-- Main CSS File -->
<link href="{{ asset('/css/style.css') }}" rel="stylesheet">

<title>cvkreatif.com @if(isset($page_title))| {{$page_title}} @endif</title>
  
@stack('css-styles')
<style>
:root {
  --sidebar-width: 100px;
}
/* ========================== Navigation start ========================== */
#dashboard-sidebar {
    z-index: 999;
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    width: var(--sidebar-width);
    transition: all ease-in-out 0.5s;
    transition: all 0.5s;
    padding: 0 15px;
    overflow-y: auto;
} .mobile-nav-toggle {
  position: fixed;
  right: 15px;
  top: 15px;
  z-index: 9998;
  border: 0;
  font-size: 24px;
  transition: all 0.4s;
  outline: none !important;
  color: #fff;
  width: 40px;
  height: 40px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  line-height: 0;
  border-radius: 50px;
  cursor: pointer;
} .mobile-nav-active {
  overflow: hidden;
} .mobile-nav-active #dashboard-sidebar {
  left: 0;
}
@media (max-width: 1199px) {
  #sidebar-dashboard {
    left: calc(var(--sidebar-width) * -1);
  }
}
/* ========================== Navigation end ========================== */
@media (max-width: 768px) {
}
</style>
</head>
<body>

<!-- sidebar start -->
<div class="container-fluid">
    <div class="row flex-nowrap">
        <div class="col-auto px-0">
            <div id="sidebar-dashboard" class="collapse collapse-horizontal border-end fixed">
                <div id="sidebar-nav" class="list-group border-0 rounded-0 text-sm-start min-vh-100 pt-2 px-3 bg-dark text-light" style="width:240px">
                    <a href="#" class="text-center px-4" data-bs-parent="#sidebar-dashboard">
                        <img src="{{asset('img/profiles/'.Auth::user()->profile->image)}}" alt="" class="img-fluid img-thumbnail rounded rounded-circle">
                    </a>
                    <hr class="text-white mb-3" style="height:2px"/>
                    <ul class="bx-ul fs-12">
                        <li class="mb-3"><a href="/" data-bs-parent="#sidebar-dashboard"><i class='bx bxs-home'></i>Home</a></li>
                        <li class="mb-3"><a href="#" data-bs-parent="#sidebar-dashboard"><i class='bx bxs-dashboard'></i>Overview</a></li>
                        <li class="mb-3"><span role="button" class="text-truncate mb-2" data-bs-parent="#sidebar-dashboard" data-bs-toggle="collapse" data-bs-target="#submenu-data" aria-expanded="false" aria-controls="submenu-data"><i class='bx bx-edit-alt'></i>Edit data</span></li>
                        <ul class="collapse nav-submenu bx-ul mb-3" id="submenu-data">
                            <li class="mb-2"><a href="/" class=""><i class='bx bx-right-arrow'></i>List Item 1</a></li>
                            <li class="mb-2"><a href="/" class=""><i class='bx bx-right-arrow'></i>List Item 2</a></li>
                        </ul>
                        <li class="mb-3"><a href="/" data-bs-parent="#sidebar-dashboard"><i class='bx bxs-cog'></i>Config</a></li>
                        <li class="mb-3"><a href="/" data-bs-parent="#sidebar-dashboard"><i class='bx bx-bar-chart-alt'></i>Analytics</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col ps-md-3 pt-2">
            <div class="d-flex py-2 mb-3">
                <span role="button" data-bs-target="#sidebar-dashboard" data-bs-toggle="collapse" class="rounded box-shadow-2 px-2 py-1"><i class="bx bx-sm bx-menu"></i></span>
            </div>
            @yield('content') <!-- Contents here! -->
        </div>
    </div>
</div>
<!-- ======= sidebar end ======= -->

<!-- Vendor JS Files -->
<script src="{{ asset('/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('/vendor/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('/vendor/popper/popper.min.js') }}"></script>

<!-- Template Main JS File -->
<script src="{{ asset('/js/main.js') }}"></script>


<script type="text/javascript">
$(window).resize(function() {
  if($(window).width() < 992) {
      $('#sidebar-dashboard').removeClass('show');
  } else {
      $('#sidebar-dashboard').removeClass('show').addClass('show');
  }
});
$(document).ready(function(){
  if($(window).width() < 992) {
      $('#sidebar-dashboard').removeClass('show');
  } else {
      $('#sidebar-dashboard').removeClass('show').addClass('show');
  }
  // tooltip
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
  })

  $('.popper').popover({ // require popper.js
      trigger: 'hover',
      html: true,
      placement: 'bottom',
      container: 'body'
  });
  @if(session('success'))
    successMessage("{{ session('success') }}");
  @elseif(session('error'))
    errorMessage("{{ session('error') }}");
  @endif
  @if(isset($_GET['success']))
    Swal.fire({
      icon: 'success',
      title: "{{$_GET['success']}}",
      showConfirmButton: false,
      timer: 3000
    });
  @endif
  @if(isset($_GET['info']))
    Swal.fire({
      icon: 'info',
      title: "{{$_GET['info']}}",
      showConfirmButton: false,
      timer: 3000
    });
  @endif
  
});
function successMessage(message) { toastr.success(message, 'Success!'); } 
function infoMessage(message) { toastr.info(message, 'Info'); } 
function warningMessage(message) { toastr.error(message, 'Warning!'); } 
function errorMessage(message) { toastr.error(message, 'Error!'); } 
</script>

@stack('scripts')
</body>

</html>