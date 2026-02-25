@guest
<?php header("Location: /?login=required"); die(); ?>
@endguest

@extends('layouts.master')

@push('css-styles')
<style>
#main { min-height: 100vh; background: #f9f9f9; }
.bl-darkblue-md { color: #374785; }

@media (max-width: 768px) {
    #section-form { padding-top: 20px; }
}
</style>
@endpush

@section('content')


<section id="section-form" class="py-40">
    <div class="container">

        @include('cv.partials.wizard_progressbar')
        @include('cv.partials.wizard_disclaimer')

        <!-------- form start -------->
        <form id="form-profile" action="/form/cv/profile" method="POST">

        <div class="row mb-5 align-items-center">
            <div class="col-md-12 mb-4">
                <h3 class="fw-bold ps-3 mb-3 fs-32 bl-darkblue-md">Data Pribadi</h3>
            </div>

            <div class="col-md-12 card bg-white p-4 shadow-sm"> <!-- col form start -->

                <!-- name  -->
                <div class="form-group d-flex flex-remove-md mb-4">
                    <div class="form-floating col">
                        <input type="text" class="form-control" name="first_name" placeholder="Nama depan" value="@if($profile->first_name){{ $profile->first_name }}@else{{ old('first_name') }}@endif" required>
                        <label for="first_name" class="form-label">Nama depan*</label>
                    </div>
                    <span>&ensp;</span>
                    <div class="form-floating col">
                        <input type="text" class="form-control" name="last_name" placeholder="Nama belakang" value="@if($profile->last_name){{ $profile->last_name }}@else{{ old('last_name') }}@endif">
                        <label for="last_name" class="form-label">Nama belakang</label>
                    </div>
                </div>
                <!-- name end -->

                <!-- gender & birth data  -->
                <div class="form-group mb-4">
                    <div class="d-flex flex-remove-md">
                        <div class="form-floating col">
                            <select id="gender" name="gender" class="form-control form-select" required>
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
                            <input type="date" min="1950-01-01" max="{{date('Y-m-d', time())}}" id="birth_date" class="form-control" name="birth_date" value="@if(isset($profile->birth_date)){{ $profile->birth_date }}@endif">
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
                            <input type="text" class="form-control" name="address_city" placeholder="City" value="@if(isset($profile->address_city)){{ $profile->address_city }}@else{{ old('city') }}@endif">
                            <label for="city" class="form-label">Kota / kabupaten</label>
                        </div>
                        <span>&ensp;</span>
                        <div class="form-floating col">
                            <input type="text" class="form-control" name="address_province" placeholder="Province" value="@if(isset($profile->address_province)){{ $profile->address_province }}@else{{ old('address_province') }}@endif">
                            <label for="province" class="form-label">Provinsi</label>
                        </div>
                        <span>&ensp;</span>
                        <div class="form-floating col">
                            <input type="number" class="form-control" name="address_zip" placeholder="ZIP" value="@if(isset($profile->address_zip)){{ $profile->address_zip }}@else{{ old('address_zip') }}@endif" maxlength="5">
                            <label for="address_zip" class="form-label">Kode pos</label>
                        </div>
                    </div>
                </div>
                <!-- address -->

                <!-- profession  -->
                <div class="form-group mb-4">
                    <div class="form-floating col">
                        <input type="text" class="form-control" name="profession" placeholder="Profesi" value="@if(isset($profile->profession)){{ $profile->profession }}@else{{ old('profession') }}@endif" required>
                        <label for="profession" class="form-label">Profesi*</label>
                    </div>
                </div>
                <!-- profession end -->

                <!-- biodata -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Biodata</label>
                    <textarea name="biodata" id="biodata" cols="30" rows="4" class="form-control" placeholder="Ceritakan secara singkat tentang dirimu">@if(isset($profile->biodata)){{ $profile->biodata }}@else{{ old('biodata') }}@endif</textarea>
                </div>
                <!-- biodata end -->

                <div class="form-group"><span class="text-muted fst-italic fs-11">*wajib diisi, kosongkan yang tidak perlu</span></div>

            </div><!-- col form start end -->
        </div> <!-- row end -->

        <div class="row justify-content-center mb-5"> <!-- row start -->
            <div class="col-md-12 mb-4">
                <h3 class="fw-bold ps-3 mb-3 fs-32 bl-darkblue-md">Media Sosial</h3>
            </div>
            <div class="col-md-12 card bg-white py-4 px-5 shadow-sm">

                <!-- linkedin -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Email*</label>
                    <div class="input-group rounded mb-3">
                        <span class="input-group-text text-white" style="background:#BB001B"><i class='bx bx-envelope'></i></span>
                        <input type="text" name="prof_email" class="form-control" placeholder="Email" value="@if(isset($profile->prof_email)){{ $profile->prof_email }}@else{{ Auth::user()->email }}@endif">
                    </div>
                    <p class="fst-italic text-muted fs-11 mb-0">*alamat email yang akan ditayangkan pada halaman CV</p>
                </div>
                <!-- linkedin end -->

                <!-- linkedin -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">LinkedIn</label>
                    <div class="input-group rounded mb-3">
                        <span class="input-group-text text-white" style="background:#0e76a8"><i class='bx bxl-linkedin'></i></span>
                        <input type="text" name="li_username" class="form-control" placeholder="Username" value="@if(isset($profile->li_username)){{ $profile->li_username }}@else{{ old('li_username') }}@endif">
                    </div>
                    <input type="text" name="li_url" class="form-control" placeholder="Profile URL" value="@if(isset($profile->li_url)){{ $profile->li_url }}@else{{ old('li_url') }}@endif">
                </div>
                <!-- linkedin end -->

                <!-- twitter -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Twitter</label>
                    <div class="input-group rounded mb-3">
                        <span class="input-group-text text-white" style="background:#1DA1F2"><i class='bx bxl-twitter'></i></span>
                        <input type="text" name="tw_username" class="form-control" placeholder="Username" value="@if(isset($profile->tw_username)){{ $profile->tw_username }}@else{{ old('tw_username') }}@endif">
                    </div>
                    <input type="text" name="tw_url" class="form-control" placeholder="Profile URL" value="@if(isset($profile->tw_url)){{ $profile->tw_url }}@else{{ old('tw_url') }}@endif">
                </div>
                <!-- linkedin end -->

                <!-- instagram -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Instagram</label>
                    <div class="input-group rounded mb-3">
                        <span class="input-group-text text-white" style="background:#dd2a7b"><i class='bx bxl-instagram'></i></span>
                        <input type="text" name="ig_username" class="form-control" placeholder="Username" value="@if(isset($profile->ig_username)){{ $profile->ig_username }}@else{{ old('ig_username') }}@endif">
                    </div>
                    <input type="text" name="ig_url" class="form-control" placeholder="Profile URL" value="@if(isset($profile->ig_url)){{ $profile->ig_url }}@else{{ old('ig_url') }}@endif">
                </div>
                <!-- instagram end -->

                <!-- facebook -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Facebook</label>
                    <div class="input-group rounded mb-3">
                        <span class="input-group-text text-white" style="background:#3b5998"><i class='bx bxl-facebook'></i></span>
                        <input type="text" name="fb_username" class="form-control" placeholder="Username" value="@if(isset($profile->fb_username)){{ $profile->fb_username }}@else{{ old('fb_username') }}@endif">
                    </div>
                    <input type="text" name="fb_url" class="form-control" placeholder="Profile URL" value="@if(isset($profile->fb_url)){{ $profile->fb_url }}@else{{ old('fb_url') }}@endif">
                </div>
                <!-- facebook end -->

                <!-- Website -->
                <div class="form-group mb-4">
                    <label class="text-muted mb-2">Website</label>
                    <div class="input-group rounded mb-3">
                        <span class="input-group-text text-white" style="background:#404040"><i class='bx bx-link-alt'></i></span>
                        <input type="text" name="web_name" class="form-control" placeholder="Site name" value="@if(isset($profile->web_name)){{ $profile->web_name }}@else{{ old('web_name') }}@endif">
                    </div>
                    <input type="text" name="web_url" class="form-control" placeholder="Site URL" value="@if(isset($profile->web_url)){{ $profile->web_url }}@else{{ old('web_url') }}@endif">
                </div>
                <!-- Website end -->

            </div>
        </div> <!-- row end -->


        <div class="row"> <!-- row start -->
            <!-- form button -->
            <div class="d-flex justify-content-end align-items-center">
                <hr class="col me-3" style="height:2px"/>
                <button type="submit" class="btn btn-success me-2 disabled btn-form-save"><i class='bx bxs-save' ></i> Simpan</button>
                <a href="/wizard/education?from=10" class="btn-nav btn btn-primary me-2"><i class='bx bx-right-arrow-alt' ></i> Selanjutnya</a>
            </div>
            <!-- form button end -->
        </div> <!-- row end -->

        </form>
        <!-------- form end -------->

    </div>
</section>

@endsection

@push('scripts')
<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});
/* -------------------------------------- Ajax start --------------------------------- */
var edited = false;
$('#form-profile').change(function(e){
    edited = true;
});
$('#form-profile').submit(function(e){
    e.preventDefault();
    var data = {
        action: 'update_profile', 
        first_name: $("[name='first_name']").val(), last_name: $("[name='last_name']").val(),
        gender: $("[name='gender']").val(), birth_date: $("[name='birth_date']").val(),
        address_city: $("[name='address_city']").val(), address_province: $("[name='address_province']").val(),
        address_zip: $("[name='address_zip']").val(), profession: $("[name='profession']").val(),
        biodata: $("[name='biodata']").val(), prof_email: $("[name='prof_email']").val(),
        li_username: $("[name='li_username']").val(), li_url: $("[name='li_url']").val(),
        tw_username: $("[name='tw_username']").val(), tw_url: $("[name='tw_url']").val(),
        ig_username: $("[name='ig_username']").val(), ig_url: $("[name='ig_url']").val(),
        fb_username: $("[name='fb_username']").val(), fb_url: $("[name='fb_url']").val(),
        web_name: $("[name='web_name']").val(), web_url: $("[name='web_url']").val(),
    }
    $.ajax({
        type: "POST",
        url: "/ajax/cv",
        data: data,
        dataType: 'JSON',
        success: function (data) {
            successMessage('Profil anda berhasil tersimpan');
            $('.btn-form-save').addClass('disabled');
        }, error:function(data) {
            errorMessage('Terdapat kesalahan')
        },
    });
    edited = false;
});
$('.btn-nav').click(function(e){
    e.preventDefault();
    var url = $(this).attr('href');
    if(edited == true) {
        Swal.fire({
            title: 'Lanjutkan?',
            icon: 'info',
            text: "Perubahan yang anda buat belum disimpan",
            showCancelButton: true,
            cancelButtonColor: '#666',
            cancelButtonText: 'Batalkan',
            confirmButtonColor: '#0d6efd',
            confirmButtonText: "Lanjutkan"
            }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        })
    } else {
        window.location.href = url;
    }
});
/* -------------------------------------- Ajax end --------------------------------- */
$(document).ready(function(e){
    // Progressbar
    $('.progress-list').removeClass('progress-list-active');
    $('#progress-list-profile').addClass('progress-list-active');
    $('.progress-bar').css('width','10%').attr('aria-valuenow','10');

    // Form
    $('#form-profile').change(function(e){
        $('.btn-form-save').removeClass('disabled');
    });
});
</script>
<script src="{{ asset('/js/script_progressbar.js') }}"></script>
@endpush