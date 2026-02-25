@extends('layouts.master_cv')

@push('css-styles')
<style>
:root {
  --sidebar-width: 100px;
}
img { max-height: 320px; }
td.fw-bold { color: #0563bb; }

.row-title::after {
    content: "";
    display: flex;
    width: 20%;
    padding-top: 10px;
    margin: auto;
    border-bottom: 2px solid var(--bs-primary);
}

/* ========================== Navigation start ========================== */
#sidebar-theme {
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
} .mobile-nav-active #sidebar-theme {
  left: 0;
}
/* ========================== Navigation end ========================== */

#theme-content, #section-topbar {
    padding-left: var(--sidebar-width);
    transition: all ease-in-out 0.5s;
    transition: all 0.5s;
}

#section-intro {
    @if($user->profile->cover_image)
    background: url("{{asset('img/covers/'.$user->profile->cover_image)}}") center center fixed;
    background-size: cover;
    @else
    background: url("{{asset('img/bg/default.jpg')}}") center center fixed;
    @endif
}

#section-about .about-img img { min-height: 320px; }

/* ------------------------------- item start ------------------------------- */
.edu-item, .exp-item {
  padding: 0 0 0 20px;
  margin-top: -2px;
  border-left: 2px solid #1f5297;
  position: relative;
}
.edu-item::before, .exp-item::before {
  content: "";
  position: absolute;
  width: 16px;
  height: 16px;
  border-radius: 50px;
  left: -9px;
  top: 0;
  background: #fff;
  border: 2px solid #1f5297;
}
/* ------------------------------- item end ------------------------------- */

/* ------------------------------- isotope start ------------------------------- */
.container-filter {
  margin-top: 0;
  margin-right: 0;
  margin-left: 0;
  margin-bottom: 30px;
  padding: 0;
  text-align: center;
}

.container-filter li {
  list-style: none;
  display: inline-block;
}

.container-filter a {
  display: block;
  cursor: pointer;
  -webkit-transition: all 0.6s;
  border-bottom: 1px solid transparent;
  color: #807c7c !important;
}

.container-filter a.active {
  color: #222222 !important;
  border-bottom: 1px solid #222222;
}
/* ------------------------------- isotope end ------------------------------- */

.item-portfolio .card:hover { 
    cursor: pointer; 
    color: #fff;
    background-color: #0d6efd;
    transition: ease-in-out .3s;
} .item-portfolio img { max-height: 320px; }

.card-img-overlay { opacity: 0; color: #fff; }
.card-img-overlay:hover { background: rgba(0, 0, 0, 0.5); opacity: 1; transition: ease-in-out .4s; }

@media (max-width: 1199px) {
  #sidebar-theme {
    left: calc(var(--sidebar-width) * -1);
  }
  #theme-content, #section-topbar { padding-left: 0; }
}
</style>
@endpush

@section('content')

<!-- ======= Mobile nav toggle button ======= -->
<i class="bi bi-list mobile-nav-toggle bg-dark d-xl-none"></i>

 <!-- ======================================= Theme sidebar start ================================================== -->
 <header>
 <div id="sidebar-theme" class="d-flex flex-column flex-shrink-0 bg-dark">
    <a href="/" class="d-block py-3 px-2 link-dark text-decoration-none">
        <img src="{{ asset('/img/logo/logo.png') }}" class="img-fluid"/>
        <span class="visually-hidden">CVKreatif.com</span>
    </a>
    <hr class="text-white"/>
    <ul class="nav nav-pills nav-flush flex-column mb-auto text-center">
        <li class="nav-item">
            <a href="#section-intro" class="nav-link py-3 mb-3" aria-current="page" title="Home" data-bs-toggle="tooltip" data-bs-placement="right">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            </a>
        </li>
        <li class="nav-item">
            <a href="#section-about" class="nav-link py-3 mb-3" aria-current="page" title="Tentang saya" data-bs-toggle="tooltip" data-bs-placement="right">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </a>
        </li>
        @if(count($educations) > 0 || count($certifs_training) > 0)
        <li class="nav-item">
            <a href="#section-edu" class="nav-link py-3 mb-3" aria-current="page" title="Pendidikan" data-bs-toggle="tooltip" data-bs-placement="right">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
            </a>
        </li>
        @endif
        @if(count($work_histories) > 0 || count($experiences) > 0)
        <li class="nav-item">
            <a href="#section-exp" class="nav-link py-3 mb-3" aria-current="page" title="Pengalaman" data-bs-toggle="tooltip" data-bs-placement="right">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </a>
        </li>
        @endif
        @if(count($skills) > 0)
        <li class="nav-item">
            <a href="#section-skill" class="nav-link py-3 mb-3" aria-current="page" title="Keterampilan" data-bs-toggle="tooltip" data-bs-placement="right">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
            </a>
        </li>
        @endif
        @if(count($portfolios) > 0)
        <li class="nav-item">
            <a href="#section-portfolio" class="nav-link py-3 mb-3" aria-current="page" title="Portofolio" data-bs-toggle="tooltip" data-bs-placement="right">
                <svg aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" stroke-linecap="round" stroke-linejoin="round"></path></svg>
            </a>
        </li>
        @endif
    </ul>
</div>
</header>
<!-- ======================================= Theme sidebar end ================================================== -->

<div id="theme-content" class=""> <!-- ======================================= Theme content start ================================================== -->

<section id="section-intro" class="bg-light vh-100">
    <div class="container h-100 justify-content-center align-items-center">
        <div class="row d-flex h-100 justify-content-center align-items-center"> <!-- row start -->
            <div class="col-md-12 text-center mb-3">
                <div class="mb-5">
                    <!-- <img src="{{ asset('/img/profiles/'.$user->profile->image) }}" class="rounded-circle shadow mb-3"/> -->
                    <h1 class="fw-bolder fs-48 mb-2">{{$user->profile->first_name.' '.$user->profile->last_name}}</h1>
                    <h3 class="display-5 fs-28">{{$user->profile->profession}}</h3>
                </div>
                <div class="d-flex justify-content-center">
                    @if(isset($user->profile->prof_email))
                    <div class="d-flex align-items-center mx-2">
                        <a href="mailto:{{$user->profile->prof_email}}" class="popper" title="{{$user->profile->prof_email}}" target="_blank" rel="noopener noreferrer">
                            <span class="fs-16 text-white py-1 px-2 rounded me-2" style="background:#BB001B"><i class='bx bx-envelope'></i></span>
                        </a>
                    </div>
                    @endif
                    @if(isset($user->profile->li_username))
                    <div class="d-flex align-items-center mx-2">
                        <a href="{{$user->profile->li_url}}" class="popper" title="{{$user->profile->li_username}}" target="_blank" rel="noopener noreferrer">
                            <span class="fs-16 text-white py-1 px-2 rounded me-2" style="background:#0e76a8"><i class='bx bxl-linkedin'></i></span>
                        </a>
                    </div>
                    @endif
                    @if(isset($user->profile->ig_username))
                    <div class="d-flex align-items-center mx-2">
                        <a href="{{$user->profile->ig_url}}" class="popper" title="{{$user->profile->ig_username}}" target="_blank" rel="noopener noreferrer">
                            <span class="fs-16 text-white py-1 px-2 rounded me-2" style="background:#dd2a7b"><i class='bx bxl-instagram'></i></span>
                        </a>
                    </div>
                    @endif
                    @if(isset($user->profile->web_name))
                    <div class="d-flex align-items-center mx-2">
                        <a href="{{$user->profile->web_url}}" class="popper" title="{{$user->profile->web_name}}" target="_blank" rel="noopener noreferrer">
                            <span class="fs-16 text-white py-1 px-2 rounded me-2" style="background:#404040"><i class='bx bx-link-alt'></i></span>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div> <!-- row end -->
    </div>
</section>

<section id="section-about" class="bg-light py-5">
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center"> <!-- row start -->
            <div class="col-md-10 text-center mb-4">
                <h3 class="row-title display-5 text-primary mb-4">Tentang Saya</h3>
            </div>
            <div class="col-md-10 d-flex gap-3 justify-content-center align-items-center flex-remove-md">
                <div class="about-img text-center mb-3">
                    <a href="{{ asset('/img/profiles/'.$user->profile->image) }}" class="glightbox1" data-glightbox="gallery: profile">
                        <img src="{{ asset('/img/profiles/'.$user->profile->image) }}" class="rounded rounded-circle shadow mb-3"/>
                    </a>
                </div>
                <div class="about-data col mb-3">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <td class="fw-bold">Nama Lengkap</td>
                                <td>{{$user->profile->first_name.' '.$user->profile->last_name}}</td>
                            </tr>
                            @if(isset($user->profile->birth_date))
                            <tr>
                                <td class="fw-bold">Tanggal Lahir</td>
                                <td>{{date('d F Y', strtotime($user->profile->birth_date))}}</td>
                            </tr>
                            @endif
                            @if(isset($user->profile->address_city))
                            <tr>
                                <td class="fw-bold">Domisili</td>
                                <td>{{$user->profile->address_city.', '.$user->profile->address_province}}</td>
                            </tr>
                            @endif
                            @if(isset($user->profile->contact))
                            <tr>
                                <td class="fw-bold">Kontak</td>
                                <td>{{$user->profile->contact}}</td>
                            </tr>
                            @endif
                            @if(isset($user->profile->prof_email))
                            <tr>
                                <td class="fw-bold">Email</td>
                                <td>{{$user->profile->prof_email}}</td>
                            </tr>
                            @endif
                            @if(isset($user->profile->web_url))
                            <tr>
                                <td class="fw-bold">Website</td>
                                <td><a href="{{$user->profile->web_url}}" target="_blank" rel="noopener noreferrer">{{$user->profile->web_name}}</a></td>
                            </tr>
                            @endif
                            @if($user->profile->biodata)
                            <tr>
                                <td colspan="2" class="text-secondary fst-italic">"{{$user->profile->biodata}}"</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div> <!-- row end -->
    </div>
</section>

@if(count($educations) > 0 || count($certifs_training) > 0)
<section id="section-edu" class="bg-white py-5">
    <div class="container pb-4">
        <div class="row d-flex justify-content-center align-items-center"> <!-- row start -->
            <div class="col-md-10 text-center mb-4">
                <h3 class="row-title display-5 text-primary">Pendidikan</h3>
            </div>
            @if(count($educations) > 0)
            <div class="col-md-12 mb-3">
                <h3 class="border-start border-4 border-primary ps-3 text-primary mb-4">Riwayat Pendidikan</h3>
                <?php $i = 300 ?>
                @foreach($educations as $edu)
                <!-- item start -->
                <div class="edu-item-container card p-4 rounded shadow-sm mb-4" data-aos="fade-right" data-aos-duration="{{$i}}">
                    <div class="edu-item">
                        <h4 class="fs-16 fw-bold text-uppercase text-primary mb-2" style="margin-top:-4px">{{$edu->institution}}</h4>
                        <p class="fst-italic text-secondary fs-12 mb-1">{{$edu->year_start.' - '.$edu->year_end}}</p>
                        <p class="fs-12 mb-0">{{$edu->major}}</p>
                        @if($edu->description)<p class="mb-0">{{$edu->description}}</p>@endif
                    </div>
                </div>
                <!-- item end -->
                <?php $i += 300 ?>
                @endforeach
            </div>
            @endif
            @if(count($certifs_training) > 0)
            <div class="col-md-12">
                <h3 class="border-start border-4 border-primary ps-3 text-primary mb-4">Sertifikat</h3>
            </div>
            <!-- filter start -->
            <div class="col-md-12 mb-4">
                <div class="text-center">
                    <ul class="col container-filter list-unstyled fs-12 mb-0" id="filter-certificate">
                        <li><a class="categories mx-3 active" data-filter="*">All</a></li>
                        @foreach($certifs_training_categories as $item)
                        <?php $trim = str_replace(' ', '_', $item->category); ?>
                        <li><a class="categories mx-3" data-filter=".{{strtolower($trim)}}">{{$item->category}}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <!-- filter end -->
            <div class="col-md-12">
                <div class="container-certificate d-flex flex-wrap">
                    <?php $j = 300 ?>
                    @foreach($certifs_training as $certif)
                    <?php $trim = str_replace(' ', '_', $certif->category); ?>
                    <!-- item start -->
                    <div class="{{strtolower($trim)}} certificate-item me-4 mb-3 bg-light text-primary" data-aos="fade-up" data-aos-duration="{{$j}}">
                        <div class="card rounded shadow-sm" data-id="{{$certif->id}}">
                            <div class="my-auto text-center p-3">
                                <a href="{{asset('img/certificates/'.$certif->image)}}" class="glightbox" data-glightbox="gallery: certificate_training; title: {{$certif->title}} @if($certif->issued_by)by {{$certif->issued_by}}@endif; description: {{$certif->description}};">
                                    <img src="{{asset('img/certificates/'.$certif->image)}}" class="certif-img img-fluid mb-3"/>
                                </a>
                                <p class="fs-10 mb-0">{{$certif->title}}</p>
                            </div>
                        </div>
                    </div>
                    <!-- item end -->
                    <?php $j += 300 ?>
                    @endforeach
                </div>
            </div>
            @endif
        </div> <!-- row end -->

    </div>
</section>
@endif

@if(count($work_histories) > 0 || count($experiences) > 0)
<section id="section-exp" class="bg-light py-5">
    <div class="container pb-4">
        <!------------------------------- row start ------------------------------->
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-md-10 text-center mb-4">
                <h3 class="row-title display-5 text-primary mb-4">Resume</h3>
            </div>
            @if(count($work_histories) > 0)
            <div class="col-md-12">
                <h3 class="border-start border-4 border-primary ps-3 text-primary mb-4">Riwayat Pekerjaan</h3>
                <?php $k = 300 ?>
                @foreach($work_histories as $wh)
                <!-- item start -->
                <div class="wh-item-container card p-4 rounded shadow-sm mb-4" data-aos="fade-right" data-aos-duration="{{$k}}">
                    <div class="wh-item">
                        <h5 class="fs-12 mb-1">
                            <span class="text-primary me-1">{{$wh->year_start}}@if($wh->year_end)@if($wh->year_end != $wh->year_start) - {{$wh->year_end}}@endif @else - Sekarang @endif</span> | 
                            <span class="ms-1">{{$wh->work_place}}</span>
                        </h5>
                        <p class="d-flex align-items-center mb-0">
                            <span class="text-uppercase fs-16 me-2" style="font-weight:500">{{$wh->role}}</span>
                            <span class="fs-10 px-2" style="background:#e4edf9">{{ucfirst($wh->employment)}}</span>
                        </p>
                        @if($wh->description)<ul class="fs-11 mb-0">
                            <?php $wh_descriptions = explode(';', $wh->description); foreach($wh_descriptions as $wh_description) { ?>
                            @if($wh_description != null)<li>{{$wh_description}}</li>@endif
                            <?php } ?>
                        </ul>@endif
                    </div>
                </div>
                <!-- item end -->
                <?php $k += 300 ?>
                @endforeach
            </div>
            @endif
            @if(count($experiences) > 0)
            <div class="col-md-12 mt-3">
                <h3 class="border-start border-4 border-primary ps-3 text-primary mb-4">Pengalaman</h3>
                <?php $l = 300 ?>
                <div id="exp-item-container" class="card p-4 rounded shadow-sm" data-aos="fade-right" data-aos-duration="{{$l}}">
                    @foreach($experiences as $exp)
                    <!-- item start -->
                    <div class="exp-item">
                        <h5 class="text-uppercase mb-2" style="font-weight:500">{{$exp->title}}</h5>
                        <p class="fs-11 mt-2 mb-2">
                            <span class="py-1 px-3" style="background:#e4edf9">{{$exp->year_start}}@if($exp->year_end)@if($exp->year_end != $exp->year_start) - {{$exp->year_end}}@endif @else - Sekarang @endif</span>
                        </p>
                        @if($exp->description)<ul class="fs-11 mb-0">
                            <?php $exp_descriptions = explode(';', $exp->description); foreach($exp_descriptions as $exp_description) { ?>
                            @if($exp_description != null)<li class="mb-2">{{$exp_description}}</li>@endif
                            <?php } ?>
                        </ul>@endif
                    </div>
                    <!-- item end -->
                    <?php $l += 300 ?>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        <!------------------------------- row end ------------------------------->
    </div>
</section>
@endif

@if(count($skills) > 0 || count($portfolios) > 0)
<section id="section-skill" class="bg-white py-5">
    <div class="container pb-4">
        <!------------------------------- row start ------------------------------->
        <div class="row d-flex justify-content-center">
            <div class="col-md-10 text-center mb-4">
                <h3 class="row-title display-5 text-primary">Keterampilan</h3>
            </div>
            <div class="col-md-12">
                <h3 class="border-start border-4 border-primary ps-3 text-primary">Keahlian</h3>
            </div>
            <!-- skill item start -->
            <?php $l = 300 ?>
            @if(count($skills) > 0)
            @foreach($skills as $skill)
            <div class="col-md-6 skill-item p-3 mb-2" data-aos="fade-right" data-aos-duration="{{$l}}">
                <div class="d-flex justify-content-between">
                    <span>{{$skill->name}}</span>
                    <span class="fs-10">{{$skill->proficiency}}0%</span>
                </div>
                <div class="progress">
                    <div class="progress-bar" role="progressbar" aria-label="{{$skill->name}}" style="width: {{$skill->proficiency}}0%" aria-valuenow="{{$skill->proficiency}}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <?php $l += 300 ?>
            @endforeach
            @endif
            <!-- skill item end -->
        </div>
        <!------------------------------- row end ------------------------------->
    </div>
</section>
@endif

@if(count($portfolios) > 0)
<section id="section-portfolio" class="bg-light py-5">
    <div class="container pb-4">
        <!------------------------------- row start ------------------------------->
        <div class="row d-flex justify-content-center">
            <div class="col-md-10 text-center mb-4">
                <h3 class="row-title display-5 text-primary">Portofolio</h3>
            </div>
            <!-- portfolio gallery start -->
            <div class="col-md-12">
                <!-- filter start -->
                <div class="text-center mb-4">
                    <ul class="col container-filter list-unstyled fs-12 mb-0" id="filter-portfolio">
                        <li><a class="categories mx-3 active" data-filter="*">All</a></li>
                        @foreach($portfolio_categories as $item)
                        <?php $trim = str_replace(' ', '_', $item->category); ?>
                        <li><a class="categories mx-3" data-filter=".{{strtolower($trim)}}">{{$item->category}}</a></li>
                        @endforeach
                    </ul>
                </div>
                <!-- filter end -->
                <div class="container-portfolio row">
                    <?php $m = 300 ?>
                    @foreach($portfolios as $portfolio)
                    <?php $trim = str_replace(' ', '_', $portfolio->category); ?>
                    <!-- item start -->
                    <div class="col-md-6 item-portfolio {{strtolower($trim)}} mb-3" data-aos="fade-up" data-aos-duration="{{$m}}">
                        <div class="card">
                            <img src="{{asset('img/portfolios/'.$portfolio->image)}}" class="card-img"/>
                            <div class="card-img-overlay d-flex">
                                <div class="m-auto text-light text-center">
                                    <p class="fs-14 fw-bold">{{$portfolio->title}}</p>
                                    <p class="mb-2"><a href="/portfolio/{{$portfolio->id}}" class="btn btn-outline-light btn-sm d-flex align-items-center justify-content-center">Detail &raquo;</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- item end -->
                    <?php $m += 300 ?>
                    @endforeach
                </div>
            </div>
            <!-- portfolio gallery end -->
        </div>
        <!------------------------------- row end ------------------------------->
    </div>
</section>
@endif

<section id="section-footer" class="bg-dark py-4">
    <div class="container">
        <div class="row d-flex justify-content-center align-items-center py-5"> <!-- row start -->
            <div class="col-md-8 text-center">
                <p class="text-light">Powered by : <b>cvkreatif.com</b></p>
            </div>
        </div> <!-- row end -->
    </div>
</div>

</div> <!-- ======================================= Theme content end ================================================== -->

@endsection

@push('scripts')
<script src="{{ asset('/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('/vendor/isotope-layout/masonry.pkgd.min.js') }}"></script>
<script>
/* -------------------- isotope start -------------------- */
$(window).on('load', function() {
    var $certificate_container = $('.container-certificate');
    var $certificate_filter = $('#filter-certificate');
    $certificate_container.isotope({
        filter: '*',
        layoutMode: 'masonry',
        animationOptions: {
            duration: 750,
            easing: 'linear'
        }
    });
    $certificate_filter.find('a').click(function() {
        let selector = $(this).attr('data-filter');
        $certificate_filter.find('a').removeClass('active');
        $(this).addClass('active');
        $certificate_container.isotope({
            filter: selector,
            animationOptions: {
                animationDuration: 750,
                easing: 'linear',
                queue: false,
            }
        });
        return false;
    });
    
    var $portfolio_container = $('.container-portfolio');
    var $portfolio_filter = $('#filter-portfolio');
    $portfolio_container.isotope({
        filter: '*',
        layoutMode: 'masonry',
        animationOptions: {
            duration: 750,
            easing: 'linear'
        }
    });
    $portfolio_filter.find('a').click(function() {
        let selector = $(this).attr('data-filter');
        $portfolio_filter.find('a').removeClass('active');
        $(this).addClass('active');
        $portfolio_container.isotope({
            filter: selector,
            animationOptions: {
                animationDuration: 750,
                easing: 'linear',
                queue: false,
            }
        });
        return false;
    });
});
 
/* -------------------- isotope end -------------------- */

$(window).resize(function() {
  if($(window).width() < 1199) {
      $('.about-data').removeClass('ps-5');
  } else {
      $('.about-data').removeClass('ps-5').addClass('ps-5');
  }
});
$(document).ready(function(){ 

    // window size
    if($(window).width() < 1199) {
        $('.about-data').removeClass('ps-5');
    } else {
        $('.about-data').removeClass('ps-5').addClass('ps-5');
    }
});

$('.nav-link').click(function(){
    $('.nav-link').removeClass('active');
    $(this).addClass('active');
});


</script>
@endpush