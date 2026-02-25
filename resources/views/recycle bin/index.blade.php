<!-- Check login status -->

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
<meta property="og:image" content="{{ asset('img/theme_preview/default.png') }}" />
<meta property="og:image:type" content="image/jpg" />
<meta property="og:image:width" content="1366" />
<meta property="og:image:height" content="768" />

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
<link href="{{ asset('/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
<link href="{{ asset('/vendor/aos/aos.css') }}" rel="stylesheet">

<!-- Main CSS File -->
<link href="{{ asset('/css/style.css') }}" rel="stylesheet">

<title>CVKreatif.com</title>

<style>
.section-title { font-family: 'Raleway',sans-serif; font-weight: bold; }
.title-dark { color: #124265; } .title-light { color: #f1f1f1; }

#section-hero { background: #f8e9a1; padding-top: 60px; padding-bottom: 60px; }
/* .hero-category-item img:hover { box-shadow: 2px 2px 10px #333; cursor: pointer; } */

#section-users .users-container { padding-left: 40px; padding-right: 40px; }

@media (max-width: 768px) {
  #section-hero { padding-top: 20px; padding-bottom: 20px; }
  .hero-intro img { padding-bottom: 20px; }
  #section-topbar, .hero-category-row { display: none; }
  #section-users .users-container { padding: 20px; }
}
</style>
</head>
<body>

<!-- section-hero -->
<section id="section-hero">
    <div class="container">
        <div class="row align-items-center justify-content-center mb-4 hero-intro">
          <div class="col-md-4 text-end px-4">
            <img class="img-fluid" src="{{ asset('/img/materials/flaticon-desk-man-pc-shadow.png') }}" style="max-height: 480px"/>
          </div>
          <div class="col-md-4 px-4">
            <h1 class="fw-bold text-capitalize mb-4" style="color:#374785; font-size:36pt; lettter-spacing:2em">Buat halaman portofolio kamu di sini, gratis!</h1>
            @auth
            @if(isset(Auth::user()->profile) && isset(Auth::user()->config))
            <a href="/cv/{{Auth::user()->username}}" class="btn btn-outline-primary px-4 rounded"><i class='bx bx-file me-1' ></i> Halaman CV Saya</a>
            @else
            <a href="/wizard/profile" class="btn btn-outline-primary px-4 rounded"><i class='bx bx-message-square-add me-1' ></i> Buat CV Baru</a>
            @endif
            @else
            <a href="#" class="btn btn-outline-primary w-100 mb-2 btn-modal-login">Sign in</a>
            <p>Belum punya akun? <a href="#" class="text-primary btn-modal-register"><u>Sign up</u></a></p>
            @endauth
          </div>
        </div>
        <div class="row align-items-center justify-content-center hero-category-row">
          <div class="col-md-10">
            <h5 class="text-center fw-bold mb-3">Atau jelajahi CV orang lain berdasarkan :</h5>
            <div class="d-flex justify-content-center hero-category-container">
                <a href="#section-users"><div class="text-center me-5 hero-category-item">
                  <img class="img-fluid img-thumbnail rounded-circle mb-3" src="{{ asset('/img/materials/round-man-profession.png') }}" style="max-height: 150px" alt=""/>
                  <h5 class="mb-2">Profesi</h5>
                </div></a>
                <a href="#section-users"><div class="text-center me-5 hero-category-item">
                  <img class="img-fluid img-thumbnail rounded-circle mb-3" src="{{ asset('/img/materials/round-man-skill.png') }}" style="max-height: 150px" alt=""/>
                  <h5 class="mb-2">Keahlian</h5>
                </div></a>
                <a href="#section-users"><div class="text-center me-5 hero-category-item">
                  <img class="img-fluid img-thumbnail rounded-circle mb-3" src="{{ asset('/img/materials/round-man-interest.png') }}" style="max-height: 150px" alt=""/>
                  <h5 class="mb-2">Minat</h5>
                </div></a>
                <a href="#section-users"><div class="text-center me-5 hero-category-item">
                  <img class="img-fluid img-thumbnail rounded-circle mb-3" src="{{ asset('/img/materials/round-earth-location.png') }}" style="max-height: 150px" alt=""/>
                  <h5 class="mb-2">Domisili</h5>
                </div></a>
            </div>
          </div>
        </div>
    </div>
</section>
<!-- section-hero end -->

@include('layouts/partials/navbar')

<div id="wrapper-content"> <!-- wrapper-content start -->

<!-- section-intro start  -->
<section id="section-intro" class="bg-white py-5">
  <div class="container">
    <div class="row py-5 align-items-center justify-content-center">
      <div class="col-md-10 text-center">
          <p class="mb-0">
              CVKreatif.com merupakan platform yang menyediakan sarana untuk membuat <b>halaman portofolio online</b> secara gratis. Disini, kamu juga bisa melihat halaman portofolio orang lain dan menjalin koneksi dengan sesama user. Kamu juga bisa membagikan link halaman CV kamu lewat media sosial atau melampirkannya ke CV fisik kamu agar dapat diakses oleh orang lain.
          </p>
      </div>
    </div>
  </div>
</section>
<!-- section intro end -->

<!-- section-users  -->
<section id="section-users" class="bg-light">
  <div class="container-fluid">
    <div class="row py-5 align-items-center justify-content-center users-container">

    <?php $i = 1; ?>
    @forelse($users as $user)
    <!-- card  -->
    <div class="col-lg-3 pb-3 users-card" data-aos="flip-left" data-aos-duration="600" data-aos-delay="{{$i*100}}">
      <div class="card">
        <div class="card-body">
          <div class="card-title d-flex flex-wrap align-items-center users-profile">
            <img src="{{ asset('/img/profiles/'.$user->profile->image) }}" alt="" class="shadow-sm img-fluid rounded-circle me-2 users-card-img" style="max-height:60px"/>
            <div>
              <p class="mb-0"><b>{{$user->profile->first_name.' '.$user->profile->last_name}}</b> • <span class="text-muted fst-italic">{{$user->username}}</span></p>
              <p class="fst-italic mb-0">{{$user->profile->profession}}</p>
            </div>
          </div>
          <hr class="hide-sm"/>
          @if($user->profile->address_city)<p class="mb-2 fs-11"><i class='bx bx-current-location' ></i> 
            <a href="/">{{$user->profile->address_city}}</a>@if($user->profile->address_province), <a href="/">{{$user->profile->address_province}}</a> @endif
          </p>@endif
          @if($user->skill)<p class="mb-2 fs-11"><i class='bx bxs-brush'></i>
            @foreach($user->skill as $skill) <a href="/">{{$skill->skill}}</a>, @endforeach
          </p>@endif
          @if($user->profile->biodata)<p class="mb-3 text-secondary text-truncate btn-modal-users-bio"><span>{{$user->profile->biodata}}</span></p>@endif
          <div class="d-flex flex-wrap">
            <a href="/cv/{{$user->username}}" class="btn btn-sm btn-success mb-2 me-2"><i class='bx bx-show'></i> kunjungi halaman CV</a>
            <!-- <a href="#" class="btn btn-sm btn-primary mb-2 disabled"><i class='bx bx-link' ></i> koneksi</a> -->
          </div>
        </div>  
      </div>
    </div>
    <!-- card end -->
    <?php $i++ ?>
    @empty
    <div class="col-md-12 py-5 text-center">
      <h1 class="display-3 text-muted">Data tidak ditemukan</h1>
    </div>
    <?php $i++ ?>
    @endforelse

    </div>
  </div>
</section>
<!-- section-users end -->

<!-- section footer start -->
<section id="section-footer" class="bg-dark">
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center py-4"> <!-- row start -->
            <div class="col-md-8 text-center">
                <span class="text-light">Powered by : <b>cvkreatif.com</b></span>
            </div>
        </div> <!-- row end -->
    </div>
</div>
<!-- section footer end -->

</div> <!-- wrapper-content end -->

<!-- =========================================== modals =========================================== -->
<div class="modal fade" id="modal-users-bio" aria-hidden="true"> 
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title align-middle fw-bold"><span class="px-2 py-1 bg-primary text-light rounded-circle me-1"><i class='bx bx-user'></i></span> Biodata</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <p id="modal-users-bio-content"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary mr-4" data-bs-dismiss="modal" aria-label="Close"><i class='bx bx-arrow-back'></i> Close</button>
            </div>
        </div>
    </div>
</div>
<!-- =========================================== modals end =========================================== -->

</body>

<!-- Vendor JS Files -->
<script src="{{ asset('/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('/vendor/scrollTo/jquery.scrollTo.js') }}"></script>
<script src="{{ asset('/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('/vendor/toastr/toastr.min.js') }}"></script>
<script src="{{ asset('/vendor/popper/popper.min.js') }}"></script>
<script src="{{ asset('/vendor/glightbox/js/glightbox.min.js') }}"></script>
<script src="{{ asset('/vendor/aos/aos.js') }}"></script>

<!-- Template Main JS File -->
<script src="{{ asset('/js/main.js') }}"></script>
<script src="{{ asset('/js/navbar.js') }}"></script>

<!-- Purecounter -->
<script src="{{ asset('/vendor/purecounter/purecounter.js') }}">
$(document).ready(function(){
    var purecounter = new PureCounter({
        selector: ".purecounter",
        duration: 2,
        delay: 10,
        once: true,
    });
});
</script>
<script type="text/javascript">
$('.btn-modal-users-bio').click(function(e){
  let bio = $(this).html();
  $('#modal-users-bio-content').html(bio);
  $('#modal-users-bio').modal('show');
});

$(document).ready(function(){
  @if(session('success'))
    successMessage("{{ session('success') }}");
  @elseif(session('error'))
    errorMessage("{{ session('error') }}");
  @endif
  @if(isset($_GET['admin']))
    Swal.fire({
      icon: 'error',
      title: "Akses ditolak!",
      text: "Anda bukan admin!",
      showConfirmButton: false,
      timer: 2000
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
  @if(isset($_GET['login']))
    errorMessage('Anda perlu login terlebih dahulu');
    $('#modal-login').modal('show');
  @endif

  $('.hero-category-item').hover(function(){
    $('img', this).css('box-shadow', '2px 2px 10px #333'); $('h5', this).css({'font-weight': "bolder", "color": "#374785"});
  }, function(){
    $('img', this).css('box-shadow', 'none'); $('h5', this).css({'font-weight': "", "color": "#202020"});
  });

  /* Scroll function */
	$(document).scroll(function() {
		var y = $(this).scrollTop(); 
		var navbar_offset = $('#section-navbar').offset().top; 
		var section_hero = $('#section-hero'); 
    var wrapper_content = $('#wrapper-content');
    var p = $('#section-hero').outerHeight();
    if (y >= navbar_offset) { 
      $('#section-navbar').addClass('fixed-top').css('box-shadow', '0 0 1px rgba(0,0,0,.125),0 1px 3px rgba(0,0,0,.2)');
      $('#wrapper-content').css('padding-top', $('#navbar').outerHeight());
    } if (y <= wrapper_content.offset().top) { 
			$('#section-navbar').removeClass('fixed-top').css('box-shadow', 'none');
      $('#wrapper-content').css('padding-top', 0);
		}
	});
  /* Scroll function end */
  
});
function successMessage(message) {
    toastr.success(message, 'Success!');
} 
function infoMessage(message) {
    toastr.info(message, 'Info');
} 
function warningMessage(message) {
    toastr.error(message, 'Warning!');
} 
function errorMessage(message) {
    toastr.error(message, 'Error!');
} 
</script>
</html>