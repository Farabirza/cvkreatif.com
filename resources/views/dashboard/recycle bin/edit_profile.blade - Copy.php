@extends('layouts.master_dashboard')

@push('css-styles')
<style>
#section-content {
    padding: 30px 20px;
}
</style>
@endpush

@section('content')

<section id="section-content">
    <div class="container">
        
        <!------------------------------- row start ------------------------->
        <div class="row mb-4">
            <div class="col-md-12 mb-3">
                <h3 class="fw-bold ps-3 border-start border-primary border-5 mb-0">Data Profil</h3>
            </div>
            <div class="col-md-12"> <!-- col form start -->
            <form action="" class="p-0">
                <table class="table table-borderless fs-11">
                    <tbody>
                        <tr><th colspan="2" class="text-primary">Data pribadi</th></tr>
                        <tr>
                            <td class="align-middle col-md-2"><label for="form-first_name">Nama depan*</label></td>
                            <td class="align-middle"><input type="text" id="form-first_name" class="form-control form-control-sm" name="first_name" value="@if($profile->first_name){{ $profile->first_name }}@else{{ old('first_name') }}@endif" required></td>
                        </tr>
                        <tr>
                            <td class="align-middle col-md-2"><label for="form-last_name">Nama belakang</label></td>
                            <td class="align-middle"><input type="text" id="form-last_name" class="form-control form-control-sm" name="last_name" value="@if($profile->last_name){{ $profile->last_name }}@else{{ old('last_name') }}@endif"></td>
                        </tr>
                        <tr>
                            <td class="align-middle col-md-2"><label for="form-gender">Jenis kelamin*</label></td>
                            <td class="align-middle">
                                <select id="form-gender" name="gender" class="form-control form-select form-select-sm" required>
                                    @if(isset($profile->gender))
                                    <option value="male" @if($profile->gender === 'male') selected @endif>Laki-laki</option>
                                    <option value="female" @if($profile->gender === 'female') selected @endif>Perempuan</option>
                                    @else
                                    <option value="select" selected disabled hidden>Gender</option>
                                    <option value="male">Laki-laki</option>
                                    <option value="female">Perempuan</option>
                                    @endif
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="align-middle col-md-2"><label for="form-birth_date">Tanggal lahir</label></td>
                            <td class="align-middle">
                                <input type="date" min="1950-01-01" max="{{date('Y-m-d', time())}}" id="form-birth_date" class="form-control form-control-sm" name="birth_date" value="@if(isset($profile->birth_date)){{ $profile->birth_date }}@endif">
                            </td>
                        </tr>
                        <tr>
                            <td class="align-middle col-md-2"><label for="form-profession">Profesi</label></td>
                            <td class="align-middle">
                                <input type="text" id="form-profession" class="form-control form-control-sm" name="profession" placeholder="Profesi" value="@if(isset($profile->profession)){{ $profile->profession }}@else{{ old('profession') }}@endif" required>
                            </td>
                        </tr>
                        <tr>
                            <td class="align-middle col-md-2"><label for="form-biodata">Biodata</label></td>
                            <td class="align-middle">
                                <textarea name="biodata" id="form-biodata" cols="30" rows="4" class="form-control form-control-sm" placeholder="Ceritakan secara singkat tentang dirimu">@if(isset($profile->biodata)){{ $profile->biodata }}@else{{ old('biodata') }}@endif</textarea>
                            </td>
                        </tr>
                        <tr><td colspan="2" class="text-primary fw-bold">Domisili</td></tr>
                        <tr>
                            <td class="align-middle col-md-2"><label for="form-address_city">Kota</label></td>
                            <td class="align-middle">
                                <input type="text" id="form-address_city" class="form-control form-control-sm" name="address_city" placeholder="City" value="@if(isset($profile->address_city)){{ $profile->address_city }}@else{{ old('city') }}@endif">
                            </td>
                        </tr>
                        <tr>
                            <td class="align-middle col-md-2"><label for="form-address_province">Provinsi</label></td>
                            <td class="align-middle">
                                <input type="text" id="form-address_province" class="form-control form-control-sm" name="address_province" placeholder="Province" value="@if(isset($profile->address_province)){{ $profile->address_province }}@else{{ old('address_province') }}@endif">
                            </td>
                        </tr>
                        <tr>
                            <td class="align-middle col-md-2"><label for="form-address_zip">Kode pos</label></td>
                            <td class="align-middle">
                                <input type="number" id="form-address_zip" class="form-control form-control-sm" name="address_zip" placeholder="ZIP" value="@if(isset($profile->address_zip)){{ $profile->address_zip }}@else{{ old('address_zip') }}@endif" maxlength="5">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
            <p class="text-secondary fst-italic fs-10 mb-0">*wajib diisi</p>
            </div> <!-- col end -->
        </div>
        <!------------------------------- row end ------------------------->

        <!------------------------------- row start ------------------------->
        <div class="row mb-4">
            <form action="/dashoard/update/social_media" method="post">
            <div class="col-md-12 fs-11">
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
<script type="text/javascript" src="{{ asset('/vendor/chart/chart.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('/vendor/chart/chartjs-plugin-datalabels.min.js') }}" ></script>
<script>

$(document).ready(function(){ 
    $('.nav-link').removeClass('active'); $('#link-edit').addClass('active'); $('#link-edit_profile').addClass('active'); $('#submenu-edit').addClass('show'); // nav-link active
});
</script>
@endpush