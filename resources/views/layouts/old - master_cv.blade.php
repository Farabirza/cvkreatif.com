@auth
@if($user->id != Auth::user()->id)
@if($user->config->access === 'draft') <?php header("Location: /?info=halaman ini tidak dibuka untuk umum"); die(); ?> @endif
@endif
@endauth

@guest
@if($user->config->access === 'registered') <?php header("Location: /?login=required"); die(); ?> @endif
@if($user->config->access === 'draft') <?php header("Location: /?info=halaman ini tidak dibuka untuk umum"); die(); ?> @endif
@endguest

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="csrf-token" content="{{ csrf_token() }}">

<meta name="keywords" lan="en" content="@if(isset($config->meta_keywords)){{$config->meta_keywords}}@else cvkreatif.com, cv kreatif, portofolio, cv online @endif" />
<meta property="og:type" content="laravel app" />
<meta property="og:title" content="cvkreatif.com" />
<meta property="og:description" content="@if($config->meta_description){{$config->meta_description}}@else Buat halaman portofolio kamu di sini, gratis! @endif" />
<meta property="og:url" content="https://www.cvkreatif.com/" />
<meta property="og:site_name" content="www.cvkreatif.com" />
<meta property="og:image" content="@if(isset($user->profile->cover_image)){{$user->profile->cover_image}}@else{{ asset('img/bg/office-1.jpg') }}@endif" />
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
<link href="{{ asset('/vendor/aos/aos.css') }}" rel="stylesheet">
<link href="{{ asset('/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
<link href="{{ asset('/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
<link href="{{ asset('/vendor/toastr/toastr.min.css') }}" rel="stylesheet">

<!-- Main CSS File -->
<link href="{{ asset('/css/style.css') }}" rel="stylesheet">

<title>cvkreatif.com @if($config->meta_title)| {{$config->meta_title}} @else | {{$user->profile->first_name.' '.$user->profile->last_name}} @endif</title>
  
@stack('css-styles')
<style>
#main { min-height: 100vh; background: #f9f9f9; }
@media (max-width: 768px) {
}
</style>
</head>
<body>

<!-- ======= Header ======= -->
@auth
@if($user->id == Auth::user()->id)
@include('layouts/partials/topbar_owner')
@endif
@endauth
<!-- ======= Header end ======= -->

<!-- ======= Main content ======= -->
<main id="main">
@yield('content') <!-- Contents here! -->

<!-- include('layouts.partials.footer') ======= Footer ======= -->
</main>
<!-- ======= Main content end ======= -->

<!-- <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a> -->

<!-- Vendor JS Files -->
<script src="{{ asset('/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('/vendor/aos/aos.js') }}"></script>
<script src="{{ asset('/vendor/glightbox/js/glightbox.min.js') }}"></script>
<script src="{{ asset('/vendor/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('/vendor/popper/popper.min.js') }}"></script>

<!-- Template Main JS File -->
<script src="{{ asset('/js/main.js') }}"></script>

<script type="text/javascript">
/* ---------------------------------------------- background layer start -------------------------------------- */
var bg_image = "{{asset('img/covers/'.Auth::user()->profile->cover_image)}}";
var r = '{{$hero_layer->r}}'; var g = '{{$hero_layer->g}}'; var b = '{{$hero_layer->b}}'; var a = '{{$hero_layer->a}}';
var bg_layer = 'linear-gradient(rgba('+r+','+g+','+b+','+a+'), rgba('+r+','+g+','+b+','+a+')),'+ 'url('+bg_image+')';
$(document).ready(function(){
    // setup background
    $('#section-intro').css({
        'background': bg_layer,
        'background-size': 'cover',
    });
});
/* ---------------------------------------------- background layer end -------------------------------------- */
  
const lightbox = GLightbox({
    touchNavigation: true,
    loop: true,
    autoplayVideos: true
});
$(document).ready(function(){
  // Animate on scroll
  AOS.init({ once: true,  easing: 'ease-in-out-sine' });
  
  // tooltip
  var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
  var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl)
  })

  // popperjs
    $('.popper').popover({ 
        trigger: 'hover',
        html: true,
        placement: 'bottom',
        container: 'body'
    });
});

// toaster simplified
function successMessage(message) { toastr.success(message, 'Success!'); } 
function infoMessage(message) { toastr.info(message, 'Info'); } 
function warningMessage(message) { toastr.error(message, 'Warning!'); } 
function errorMessage(message) { toastr.error(message, 'Error!'); } 
</script>

@stack('scripts')
</body>

</html>