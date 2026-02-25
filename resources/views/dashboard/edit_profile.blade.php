@extends('layouts.master_dashboard')

@push('css-styles')
<link href="{{ asset('/vendor/cropper/cropper.min.css') }}" rel="stylesheet">
<style>
#section-content { padding: 30px 20px; }

#container-profile-img {
    @if(Auth::user()->profile->cover_image)
    background: url("{{asset('img/covers/'.Auth::user()->profile->cover_image)}}") center center fixed;
    background-size: cover;
    @else
    background: url("{{asset('img/bg/default.jpg')}}") center center fixed;
    @endif
}


@media (max-width: 768px) {
    #section-content { padding: 30px 1%; }
}
</style>
@endpush

@section('content')

<section id="section-content" class="bg-light">
    <div class="container">

        <!------------------------------- row start ------------------------->
        <div class="row mb-4">
            <!-- Form Dashboard Profile Start -->
            <form action="/dashboard/update/profile" method="POST" class="p-0"> 
            @csrf
            <div class="col-md-12 card bg-white p-4 shadow-sm"> <!-- col form start -->

                <div class="mb-4">
                    <h3 class="fw-bold ps-3 border-start border-primary border-5 mb-0">Data profil</h3>
                </div>

                <!-- name  -->
                <div class="form-group d-flex flex-remove-md mb-4">
                    <div class="form-floating col">
                        <input type="text" class="form-control form-control-sm" name="first_name" placeholder="Nama depan" value="@if($profile->first_name){{ $profile->first_name }}@else{{ old('first_name') }}@endif" required>
                        <label for="first_name" class="form-label">Nama depan*</label>
                    </div>
                    <span>&ensp;</span>
                    <div class="form-floating col">
                        <input type="text" class="form-control form-control-sm" name="last_name" placeholder="Nama belakang" value="@if($profile->last_name){{ $profile->last_name }}@else{{ old('last_name') }}@endif">
                        <label for="last_name" class="form-label">Nama belakang</label>
                    </div>
                </div>
                <!-- name end -->

                <!-- gender & birth data  -->
                <div class="form-group mb-4">
                    <div class="d-flex flex-remove-md">
                        <div class="form-floating col">
                            <select id="gender" name="gender" class="form-control form-control-sm form-select" required>
                                <!-- <option value="select" selected disabled hidden>Gender</option> -->
                                @if(isset($profile->gender))
                                <option value="male" @if($profile->gender === 'male') selected @endif>Laki-laki</option>
                                <option value="female" @if($profile->gender === 'female') selected @endif>Perempuan</option>
                                @else
                                <option value="select" selected disabled hidden>Gender</option>
                                <option value="male">Laki-laki</option>
                                <option value="female">Perempuan</option>
                                @endif
                            </select>
                            <label for="gender" class="form-label">Jenis kelamin*</label>
                            @error('gender')
                            <div class="alert alert-danger mt-2">{{$message}}</div>
                            @enderror
                        </div>
                        <span>&ensp;</span>
                        <div class="form-floating col">
                            <input type="date" min="1950-01-01" max="{{date('Y-m-d', time())}}" id="birth_date" class="form-control form-control-sm" name="birth_date" value="@if(isset($profile->birth_date)){{ $profile->birth_date }}@endif">
                            <label for="birth_date" class="form-label">Tanggal lahir</label>
                        </div>
                    </div>
                </div>
                <!-- gender & birth data end -->
                
                <!-- address -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Domisili</label>
                    <div class="d-flex flex-remove-md">
                        <div class="form-floating col">
                            <input type="text" class="form-control form-control-sm" name="address_city" placeholder="City" value="@if(isset($profile->address_city)){{ $profile->address_city }}@else{{ old('city') }}@endif">
                            <label for="city" class="form-label">Kota / kabupaten</label>
                        </div>
                        <span>&ensp;</span>
                        <div class="form-floating col">
                            <input type="text" class="form-control form-control-sm" name="address_province" placeholder="Province" value="@if(isset($profile->address_province)){{ $profile->address_province }}@else{{ old('address_province') }}@endif">
                            <label for="province" class="form-label">Provinsi</label>
                        </div>
                        <span>&ensp;</span>
                        <div class="form-floating col">
                            <input type="number" class="form-control form-control-sm" name="address_zip" placeholder="ZIP" value="@if(isset($profile->address_zip)){{ $profile->address_zip }}@else{{ old('address_zip') }}@endif" maxlength="5">
                            <label for="address_zip" class="form-label">Kode pos</label>
                        </div>
                    </div>
                </div>
                <!-- address -->

                <!-- profession  -->
                <div class="form-group mb-4">
                    <div class="form-floating col">
                        <input type="text" class="form-control form-control-sm" name="profession" placeholder="Profesi" value="@if(isset($profile->profession)){{ $profile->profession }}@else{{ old('profession') }}@endif" required>
                        <label for="profession" class="form-label">Profesi*</label>
                    </div>
                </div>
                <!-- profession end -->

                <!-- biodata -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Biodata</label>
                    <textarea name="biodata" id="biodata" cols="30" rows="4" class="form-control form-control-sm" placeholder="Ceritakan secara singkat tentang dirimu">@if(isset($profile->biodata)){{ $profile->biodata }}@else{{ old('biodata') }}@endif</textarea>
                </div>
                <!-- biodata end -->

                <div class="mb-2"><span class="text-muted fst-italic fs-11">*Wajib diisi</span></div>

                <hr class="mb-3"/>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary"><i class='bx bxs-save me-2' ></i>Simpan</button>
                </div>

            </div> <!-- col end -->
            </form>
            <!-- Form Dashboard Profile End -->
        </div>
        <!------------------------------- row end ------------------------->

        <!------------------------------- row start ------------------------->
        <div class="row mb-4">
            <form action="/dashboard/update/social_media" method="post" class="p-0">
            @csrf
            <div class="col-md-12 card bg-white p-4 shadow-sm">
                <div class="mb-4">
                    <h3 class="fw-bold ps-3 border-start border-primary border-5 mb-0">Media sosial</h3>
                </div>
                <!-- linkedin -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Email*</label>
                    <div class="input-group rounded mb-3">
                        <span class="input-group-text text-white" style="background:#BB001B"><i class='bx bx-envelope'></i></span>
                        <input type="text" name="prof_email" class="form-control form-control-sm" placeholder="Email" value="@if(isset($profile->prof_email)){{ $profile->prof_email }}@else{{ Auth::user()->email }}@endif">
                    </div>
                    <p class="fst-italic text-muted fs-11 mb-0">*alamat email yang akan ditayangkan pada halaman CV</p>
                </div>
                <!-- linkedin end -->

                <!-- linkedin -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">LinkedIn</label>
                    <div class="input-group rounded mb-3">
                        <span class="input-group-text text-white" style="background:#0e76a8"><i class='bx bxl-linkedin'></i></span>
                        <input type="text" name="li_username" class="form-control form-control-sm" placeholder="Username" value="@if(isset($profile->li_username)){{ $profile->li_username }}@else{{ old('li_username') }}@endif">
                    </div>
                    <input type="text" name="li_url" class="form-control form-control-sm" placeholder="Profile URL" value="@if(isset($profile->li_url)){{ $profile->li_url }}@else{{ old('li_url') }}@endif">
                </div>
                <!-- linkedin end -->

                <!-- twitter -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Twitter</label>
                    <div class="input-group rounded mb-3">
                        <span class="input-group-text text-white" style="background:#1DA1F2"><i class='bx bxl-twitter'></i></span>
                        <input type="text" name="tw_username" class="form-control form-control-sm" placeholder="Username" value="@if(isset($profile->tw_username)){{ $profile->tw_username }}@else{{ old('tw_username') }}@endif">
                    </div>
                    <input type="text" name="tw_url" class="form-control form-control-sm" placeholder="Profile URL" value="@if(isset($profile->tw_url)){{ $profile->tw_url }}@else{{ old('tw_url') }}@endif">
                </div>
                <!-- linkedin end -->

                <!-- instagram -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Instagram</label>
                    <div class="input-group rounded mb-3">
                        <span class="input-group-text text-white" style="background:#dd2a7b"><i class='bx bxl-instagram'></i></span>
                        <input type="text" name="ig_username" class="form-control form-control-sm" placeholder="Username" value="@if(isset($profile->ig_username)){{ $profile->ig_username }}@else{{ old('ig_username') }}@endif">
                    </div>
                    <input type="text" name="ig_url" class="form-control form-control-sm" placeholder="Profile URL" value="@if(isset($profile->ig_url)){{ $profile->ig_url }}@else{{ old('ig_url') }}@endif">
                </div>
                <!-- instagram end -->

                <!-- facebook -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Facebook</label>
                    <div class="input-group rounded mb-3">
                        <span class="input-group-text text-white" style="background:#3b5998"><i class='bx bxl-facebook'></i></span>
                        <input type="text" name="fb_username" class="form-control form-control-sm" placeholder="Username" value="@if(isset($profile->fb_username)){{ $profile->fb_username }}@else{{ old('fb_username') }}@endif">
                    </div>
                    <input type="text" name="fb_url" class="form-control form-control-sm" placeholder="Profile URL" value="@if(isset($profile->fb_url)){{ $profile->fb_url }}@else{{ old('fb_url') }}@endif">
                </div>
                <!-- facebook end -->

                <!-- Website -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Website</label>
                    <div class="input-group rounded mb-3">
                        <span class="input-group-text text-white" style="background:#404040"><i class='bx bx-link-alt'></i></span>
                        <input type="text" name="web_name" class="form-control form-control-sm" placeholder="Site name" value="@if(isset($profile->web_name)){{ $profile->web_name }}@else{{ old('web_name') }}@endif">
                    </div>
                    <input type="text" name="web_url" class="form-control form-control-sm" placeholder="Site URL" value="@if(isset($profile->web_url)){{ $profile->web_url }}@else{{ old('web_url') }}@endif">
                </div>
                <!-- Website end -->
                
                <hr class="mb-3"/>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary"><i class='bx bxs-save me-2' ></i>Simpan</button>
                </div>

            </div>
            </form>
        </div>
        <!------------------------------- row end ------------------------->
    </div>
</section>

@endsection

@push('scripts')
<script src="{{ asset('/vendor/cropper/cropper.min.js') }}"></script>
<script type="text/javascript">
// var bg_image = $('#container-profile-img').css("background-image");

$(document).ready(function(){ 
    $('.nav-link').removeClass('active'); $('#link-edit').addClass('active'); $('#link-edit_profile').addClass('active'); $('#submenu-edit').addClass('show'); // nav-link active
});
</script>
@endpush