@guest
<?php header("Location: /?login=required"); die(); ?>
@endguest

@extends('layouts.master')

@push('css-styles')
<style>
#main { min-height: 100vh; background: #f9f9f9; }
.bl-darkblue-md { color: #374785; }
.theme-list-item:hover { cursor: pointer; box-shadow: 2px 2px 10px #333; }

.card-img-container { position: relative; }
.card-img-container:hover .card-overlay { opacity: 1; }
.card-overlay {
    position: absolute;
    top: 0;
    bottom: 0;
    left: 0;
    right: 0;
    height: 100%;
    width: 100%;
    opacity: 0;
    transition: .5s ease;
    background-color: #008CBA;
}
.card-overlay-text {
    color: white;
    font-size: 20px;
    position: absolute;
    top: 50%;
    left: 50%;
    -webkit-transform: translate(-50%, -50%);
    -ms-transform: translate(-50%, -50%);
    transform: translate(-50%, -50%);
    text-align: center;
}

#help-access { cursor: pointer; }

@media (max-width: 768px) {
    #section-form { padding-top: 20px; }
}
</style>
@endpush

@section('content')


<section id="section-form" class="py-40">
    <div class="container">

        @include('cv.partials.wizard_progressbar')


        <div class="row mb-4">
            <div class="col-md-12">
                <h3 class="fw-bold ps-3 fs-32 bl-darkblue-md">Konfigurasi</h3>
            </div>
        </div> <!-- row end -->

        <div class="row mb-4">

            <div class="col-md-12">
                <h3 class="fs-24 fw-bold">Tema</h3>
            </div>

            <?php $i = 1; ?>

            @foreach($themes as $theme)
            <div class="col-md-3 p-3"> <!-- Theme item -->
                <div class="card bg-white shadow-sm theme-list-item">
                    <div class="card-img-container">
                        <img src="{{ asset('img/theme_preview/'.$theme->preview_img) }}" class="card-img-top" alt="...">
                        <div class="card-overlay">
                            <div class="card-overlay-text">{{$theme->title}}</div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <p class="fs-12 fw-bold mb-1">{{$theme->title}}</p>
                        <p class="fs-11 text-primary mb-2">Gratis</p>
                        <button type="button" id="btn-activate-{{$i}}" data-theme-id="{{$theme->id}}" class="btn btn-primary btn-sm w-100 mb-2 btn-theme-activate"><i class='bx bx-check-double'></i> Aktif</button>
                        <!-- <a href="/" class="btn btn-success btn-sm w-100" target="_blank"><i class='bx bx-show-alt'></i> Lihat contoh</a> -->
                    </div>
                </div>
            </div> <!-- Theme item end -->
            @endforeach


            <?php $i++; ?>
        </div> <!-- row end -->
            
        <div class="row mb-4"> <!-- row start -->
            
            <!-------- form start -------->
            <form id="form-upload-cover" action="/ajax/cv" method="POST" enctype="multipart/form-data">
            <!-- <form id="form-upload-cover" action="/upload/cover_image" method="POST" enctype="multipart/form-data"> -->
            @csrf
            <input type="hidden" name="action" value="upload_cover">
            <div class="col-md-12 card p-3 mb-4">
                <div class="card-body">
                    <h3 class="fs-24 fw-bold mb-3">Gambar Sampul</h3>
                    <div class="d-flex justify-content-center align-items-center mb-3 flex-remove-md">
                        @if(Auth::user()->profile->cover_image)
                        <img src="{{asset('img/covers/'.Auth::user()->profile->cover_image)}}" id="cover_preview" class="img-fluid img-thumbnail mb-2" style="max-height:320px"/>
                        @else
                        <img src="{{asset('img/materials/noimage.jpg')}}" id="cover_preview" class="img-fluid img-thumbnail mb-2" style="max-height:320px"/>
                        @endif
                        <div class="col form-group ps-3">
                            <label for="cover_image" class="form-label">Pilih gambar</label>
                            <input type="file" name="cover_image" class="form-control mb-2" accept="image/png, image/jpeg, image/jpg"/>
                            <p class="fs-10 text-muted fst-italic mb-3">*pilih file gambar dengan format ".png, .jpg, atau .jpeg"</p>
                            <button id="btn-upload-cover" type="submit" class="btn btn-primary btn-sm disabled"><i class='bx bx-upload me-2'></i>Upload gambar</button>
                        </div>
                    </div>
                </div>
            </div>
            </form>
            <!-- form end -->

            <!-------- form start -------->
            <form id="form-config" method="POST" enctype="multipart/form-data">

            <div class="col-md-12 card p-3 mb-4">
                <div class="card-body">
                    <h3 class="fs-24 fw-bold">Aksesibilitas</h3>
                    <div class="form-group d-flex flex-remove-md justify-content-between">
                        <label class="form-label pt-2 col">Siapa saja yang dapat mengunjungi halaman CV anda? <i id="help-access" class='bx bx-help-circle' data-bs-toggle="tooltip" data-bs-placement="top" title="Penjelasan"></i></label>
                        <select name="access" class="form-control form-select col select-access" required>
                            <option value="public">Publik</option>
                            <option value="draft">Hanya saya sendiri</option>
                            <option value="registered">Pengunjung terdaftar</option>
                            <option value="link">Pengunjung dengan link</option>
                        </select>
                    </div>
                </div>
            </div>
        </div> <!-- row end -->

        <div class="row"> <!-- row start -->
            <!-- form button -->
            <div class="d-flex justify-content-end align-items-center">
                <hr class="col me-3" style="height:2px"/>
                <button type="submit" class="btn btn-success me-2 btn-form-save"><i class='bx bxs-save' ></i> Simpan</button>
                <a href="/wizard/skill?from=100" class="btn btn-secondary me-2"><i class='bx bx-left-arrow-alt' ></i> Sebelumnya</a>
                <a href="/wizard/finish?complete=true" class="btn btn-primary me-2"><i class='bx bx-right-arrow-alt' ></i> Selesai</a>
            </div>
            <!-- form button end -->
        </div> <!-- row end -->

        </form>
        <!-------- form end -------->

    </div>
</section>

            
<!-- Modal help access -->
<div class="modal fade" id="modal-help-access" aria-hidden="true"> 
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fs-18 display-5"><i class='bx bx-help-circle me-1'></i> Penjelasan menu aksesibilitas</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5 class="fw-bold">Publik</h5>
                <p class="fs-11">Semua orang dapat mengakses halaman CV tanpa perlu membuat akun CVKreatif.com. Halaman CV juga dapat diakses melalui fitur search.</p>
                <h5 class="fw-bold">Hanya saya sendiri</h5>
                <p class="fs-11">Hanya pemilik yang dapat mengakses halaman CV. Fitur ini digunakan apabila CV masih belum siap ditayangkan secara umum.</p>
                <h5 class="fw-bold">Pengunjung terdaftar</h5>
                <p class="fs-11">Dapat dicari melalui fitur search namun hanya pengunjung terdaftar yang dapat mengakses halaman CV.</p>
                <h5 class="fw-bold">Pengunjung dengan link</h5>
                <p class="fs-11">Tidak dapat dicari melalui fitur search namun siapa saja dapat mengakses halaman CV langsung melalui link yang dibagikan pemilik.</p>
            </div>
        </div>
    </div>
</div>
<!-- Modal help access end -->

@endsection

@push('scripts')
<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

/* ---------------------------------- Form config ---------------------------------- */
$('#form-config').submit(function(e){
    e.preventDefault();
    let data = {
        action: 'update_config',
        access: $("[name='access']").find(":selected").val(),
    };
    $.ajax({
        type: "POST",
        url: "/ajax/cv",
        data: data,
        dataType: 'JSON',
        success: function (data) {
            successMessage("Konfigurasi berhasil diperbaharui");
            $('.btn-form-save').addClass('disabled');
        }, error:function(data) {
            errorMessage('Terdapat kesalahan, perhatikan kembali input data anda');
            return false;
        }, complete:function(data) {
        }
    });
});
/* ---------------------------------- Form config end ---------------------------------- */

/* ---------------------------------- Upload cover ---------------------------------- */
// generate preview
$('[name="cover_image"]').change(function() {
    let reader = new FileReader();
    reader.onload = (e) => { 
        $('#cover_preview').attr('src', e.target.result); 
    }
    reader.readAsDataURL(this.files[0]); 
    $('#btn-upload-cover').removeClass('disabled');
});

// upload via ajax
$('#form-upload-cover').submit(function(e){
    e.preventDefault();
    var img = new Image();
    img.crossOrigin = 'Anonymous';
    img.onload = function(){
        var canvas = document.createElement('CANVAS');
        var ctx = canvas.getContext('2d');
        var dataURL;
        canvas.height = this.height;
        canvas.width = this.width;
        ctx.drawImage(this, 0, 0);
        // dataURL = canvas.toDataURL(outputFormat);
        // callback(dataURL);
        canvas = null; 
    };
    img.src = $('#cover_preview').attr('src');
    try {
        $.ajax({
            type: "POST",
            url: "/ajax/cv",
            data: { action: 'upload_cover', cover_image: img.src },
            dataType: "json",
            success: function(data) {
                successMessage('Gambar sampul anda berhasil diperbaharui');
            }, error: function(data) {
                errorMessage('Gambar sampul anda gagal diperbaharui');
                return false;
            }, complete: function(data) {
            }
        });
    } catch(error) {
        console.log(error);
    }
    console.log(img.src);
});

// upload image
$('#upload_cover').click(function(e){
    $(document.body).css({'cursor' : 'wait'});
    // let cover_image = $('[name="cover_image"]').val();
    let cover_image = $('#cover_preview').attr('src');
    let formData = {
        action: 'upload_cover', cover_image: cover_image,
    };
    $.ajax({
        type: "POST",
        url: "/ajax/cv",
        data: formData,
        dataType: 'JSON',
        success: function (data) {
            successMessage(data.message);
        }, error:function(data) {
            errorMessage(data.message);
            return false;
        }, complete:function(data) {
            $(document.body).css({'cursor' : 'default'});
        }
    });
});
/* ---------------------------------- Upload cover end ---------------------------------- */

$(document).ready(function(e){
    @if(isset($_GET['warn']) == 'config')
    Swal.fire({
      icon: 'error',
      title: "Gagal!",
      text: "Selesaikan dan simpan konfigurasi anda",
      showConfirmButton: false,
      timer: 2000
    });
    @endif

    // selected access
    let selected_access = '{{ $config->access }}';
    $("[name='access'] option[value='" + selected_access + "']").attr('selected', 'selected');

    // Progressbar
    $('.progress-list').removeClass('progress-list-active');
    $('#progress-list-config').addClass('progress-list-active');
    $('.progress-bar').css('width','100%').attr('aria-valuenow','100');

    // Form
    $('#form-config').change(function(e){
        $('.btn-form-save').removeClass('disabled');
    });
});

$('#help-access').click(function(){
    $('#modal-help-access').modal('show');
});

// btn-theme-activate
$('.btn-theme-activate').click(function(e) {
    $('.btn-theme-activate').removeClass('active btn-primary').addClass('btn-outline-primary').html(
        '<i class="bx bx-check"></i> Aktifkan'
    );
    $(this).addClass('active btn-primary').removeClass('btn-outline-primary').html(
        '<i class="bx bx-check-double"></i> Aktif'
    );
});

</script>
<script src="{{ asset('/js/script_progressbar.js') }}"></script>
<script src="{{ asset('/js/ajax_wizard.js') }}"></script>
@endpush