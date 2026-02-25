@guest
<?php header("Location: /?login=required"); die(); ?>
@endguest

@extends('layouts.master')

@push('css-styles')
<style>
.form-range:hover::after {
  content: attr(title);
  position: absolute;
  top: -100%;
  left: 0;
}
#main { min-height: 100vh; background: #f9f9f9; }
.bl-darkblue-md { color: #374785; }

.portfolio-item-add { min-height: 240px; }
.portfolio-item .card:hover { 
    cursor: pointer; 
    color: #fff;
    background-color: #0d6efd;
    transition: ease-in-out .3s;
} .portfolio-img { max-height: 240px; }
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
        <form id="form-skill" method="POST">

        <div class="row align-items-center"> <!-- row start -->
            <div class="col-md-12 mb-4">
                <h3 class="fw-bold ps-3 fs-32 bl-darkblue-md">Keterampilan</h3>
            </div>
            <div class="col-md-12 skill-container d-flex flex-wrap justify-content-center mb-3"> <!-- col container start -->
                
                <?php $i = 1 ?>
                @forelse($skills as $skill)
                <!-- item start --> 
                <div id="skill-list-item-{{$i}}" class="skill-content w-50 p-2"> 
                    <div class="d-flex flex-remove-md skill-list-item card shadow-sm bg-white py-3 px-4">
                        <input type="hidden" name="skill_id-{{$i}}" value="{{$skill->id}}">
                        <div class="form-group w-100 d-flex flex-remove-md mb-2">
                            <div class="col mb-2">
                                <label for="skill-{{$i}}" class="form-label text-muted fs-11">Jenis keterampilan</label>
                                <input type="text" class="form-control" name="skill-{{$i}}" value="{{$skill->skill}}" required>
                            </div>
                            <span class="remove-md">&ensp;&ensp;</span>
                            <div class="col mb-2">
                                <label for="proficiency-{{$i}}" class="form-label text-muted fs-11">Tingkat kemahiran</label>
                                <div class="d-flex">
                                    <span class="fs-11 text-danger me-3">Pemula</span>
                                    <input type="range" name="proficiency-{{$i}}" class="form-range col" value="{{$skill->proficiency}}" min="1" max="10" step="1" data-item-id="{{$i}}">
                                    <span class="fs-11 text-primary ms-3">Expert</span>
                                </div>
                                <span class="fs-11 text-muted">Level :</span> <span id="skill-prof-level-{{$i}}" class="fs-11 fw-bold skill-prof-level">{{$skill->proficiency}}</span>
                            </div>
                        </div>
                        <div class="text-end">
                            <button type="button" class="btn btn-outline-danger btn-sm btn-skill-delete mb-1" data-item-id="{{$i}}" data-skill-id="{{$skill->id}}"><i class='bx bx-trash-alt' ></i> Hapus</button>
                        </div>
                    </div>
                </div> 
                <!-- item end --> 
                <?php $i++ ?>
                @empty
                <div id="skill-list-item-{{$i}}" class="d-flex flex-remove-md skill-list-item card bg-white py-3 px-4 shadow-sm mb-4"> <!-- item --> 
                    <div class="form-group w-100 d-flex flex-remove-md mb-3">
                        <div class="col mb-2">
                            <label for="skill-{{$i}}" class="form-label text-muted fs-11">Jenis keterampilan</label>
                            <input type="text" class="form-control" name="skill-{{$i}}" placeholder="Contoh : Desain grafis" value="" required>
                        </div>
                        <span class="remove-md">&ensp;&ensp;</span>
                        <div class="col mb-2">
                            <label for="proficiency-{{$i}}" class="form-label text-muted fs-11">Tingkat kemahiran</label>
                            <div class="d-flex">
                                <span class="fs-11 text-danger me-3">Pemula</span>
                                <input type="range" name="proficiency-{{$i}}" class="form-range col" min="1" max="10" step="1" data-item-id="{{$i}}">
                                <span class="fs-11 text-primary ms-3">Expert</span>
                            </div>
                            <span class="fs-11 text-muted">Level :</span> <span id="skill-prof-level-{{$i}}" class="fs-11 fw-bold skill-prof-level"></span>
                        </div>
                    </div>
                </div> <!-- item end --> 
                <?php $i++ ?>
                @endforelse

            </div> <!-- col container end -->
            <div class="col-md-12 skill-container-new"></div> <!-- col container-new -->

            <div class="col-md-12">
                <div class="d-flex mb-4">
                    <div class="col text-center">
                        <button type="button" class="btn btn-outline-primary w-100 btn-add-item"><i class='bx bx-add-to-queue'></i> Tambahkan list</button>
                    </div>
                </div>
            </div> <!-- col end -->

        </div> <!-- row end -->

        <div class="row mb-4"> <!-- row start -->
            <!-- form button -->
            <div class="d-flex justify-content-end align-items-center">
                <hr class="col me-3" style="height:2px"/>
                <input type="hidden" name="count" value="{{$i}}">
                <button type="submit" class="btn btn-success me-2 disabled btn-form-save"><i class='bx bxs-save' ></i> Simpan</button>
            </div>
            <!-- form button end -->
        </div> <!-- row end -->

        </form>
        <!-------- form end -------->

        <!-------- row start -------->
        <div class="row align-items-center mb-3"> 
            <div class="col-md-12 mb-4">
                <h3 class="fw-bold ps-3 fs-32 bl-darkblue-md">Galeri Portofolio</h3>
            </div>
            <div class="col-md-12 portfolio-container d-flex flex-wrap mb-2">
                <!-- portfolio-item start -->
                @if($portfolios)
                @foreach($portfolios as $portfolio)
                <div class="portfolio-item me-3 mb-3 bg-light text-primary">
                    <div class="portfolio-item-edit portfolio-card card rounded shadow-sm" data-id="{{$portfolio->id}}">
                        <div class="my-auto text-center p-3">
                            <img src="{{asset('img/portfolios/'.$portfolio->image)}}" class="portfolio-img img-fluid mb-3"/>
                            <p class="fs-10 mb-0">{{$portfolio->title}}</p>
                        </div>
                    </div>
                </div>
                @endforeach
                @endif
                <!-- portfolio-item start -->
                <label for="portfolio_image">
                <div class="portfolio-item me-3 mb-3 bg-light text-primary">
                    <div class="portfolio-item-add portfolio-card card px-5 rounded shadow-sm">
                        <div class="my-auto">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="fs-14 fw-bold">Tambahkan</span>
                        </div>
                    </div>
                </div>
                </label>
                <!-- portfolio-item end -->
            </div>
            <div class="col-md-12">
                <p class="fs-11 fst-italic text-muted">*lampirkan file dalam format ".png, .jpg, dan jpeg" dengan ukuran maksimal 1mb</p>
            </div>
        </div> 
        <!-- row end -->

        <div class="row mb-4"> <!-- row start -->
            <div class="d-flex justify-content-end align-items-center">
                <hr class="col me-3" style="height:2px"/>
                <a href="/wizard/experience?from=80" class="btn btn-secondary me-2"><i class='bx bx-left-arrow-alt' ></i> Sebelumnya</a>
                <a href="/wizard/config?from=80" class="btn btn-primary me-2"><i class='bx bx-right-arrow-alt' ></i> Selanjutnya</a>
            </div>
        </div> <!-- row end -->

    </div>
</section>

<!-- modal new portfolio start -->
<div class="modal fade" id="modal-portfolio-new" aria-hidden="true"> 
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title d-flex align-items-center"><i class='bx bx-image-add me-2'></i> Upload Gambar Portofolio</h4>
                <button type="button" class="btn-close modal-portfolio-cancel" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/upload/portfolio" id="form-portfolio" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="col mb-3">
                    <img src="" id="portfolio_preview" class="img-fluid">
                </div>
                <hr/>
                <input id="portfolio_image" class="absolute w-full h-full d-none" name="portfolio_image" accept="image/png, image/jpeg, image/jpg" type="file">
                <div class="form-floating mb-3">
                    <input type="text" name="title" class="form-control" placeholder="title" value="">
                    <label for="title" class="form-label">Judul</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" name="category" class="form-control form-sm" placeholder="category" value="">
                    <label for="category" class="form-label">Kategori</label>
                </div>
                <div class="form-group mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="modal-portfolio-cancel btn btn-secondary mr-4" data-bs-dismiss="modal" aria-label="Close"><i class='bx bx-arrow-back me-1'></i>Batalkan</button>
                <button type="submit" id="modal-portfolio-submit" class="btn btn-primary"><i class='bx bxs-file-plus me-1'></i>Submit</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- modal new portfolio end -->

<!-- modal edit portfolio start -->
<div class="modal fade" id="modal-portfolio-edit" aria-hidden="true"> 
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title d-flex align-items-center"><i class='bx bx-file me-2'></i> Edit Detail Sertifikat</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/update/portfolio" id="form-portfolio-edit" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="edit-portfolio_id" value=""/>
            <div class="modal-body">
                <div id="portfolio-edit-preview" class="col mb-3"></div>
                <div class="form-floating mb-3">
                    <input type="text" name="edit-title" class="form-control" placeholder="title" value="">
                    <label for="edit-title" class="form-label">Judul</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" name="edit-category" class="form-control form-sm" placeholder="category" value="">
                    <label for="edit-category" class="form-label">Kategori</label>
                </div>
                <div class="form-group mb-3">
                    <label for="edit-description" class="form-label">Deskripsi</label>
                    <textarea name="edit-description" rows="3" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary mr-4" data-bs-dismiss="modal" aria-label="Close"><i class='bx bx-arrow-back me-1'></i>Batalkan</button>
                <a href="/delete/portfolio" id="modal-portfolio-delete" class="btn btn-danger btn-warn-delete"><i class='bx bx-trash-alt me-1'></i>Hapus</a>
                <button type="submit" id="modal-portfolio-update" class="btn btn-primary"><i class='bx bx-edit-alt me-1'></i>Update</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- modal edit portfolio end -->
@endsection

@push('scripts')
<script src="{{ asset('/js/ajax_wizard.js') }}"></script>
<script>
$(document).ready(function(){
    if($(window).width() < 992) {
        $('.skill-content').removeClass('w-50');
    } else {
        $('.skill-content').removeClass('w-50').addClass('w-50');
    }
    // Progressbar
    $('.progress-list').removeClass('progress-list-active');
    $('#progress-list-skill').addClass('progress-list-active');
    $('.progress-bar').css('width','80%').attr('aria-valuenow','80');
    // portfolio height
    var maxHeight = Math.max.apply(null, $("div.portfolio-card").map(function () {
        return $(this).height();
    }).get());
    $('.portfolio-card').css('height', maxHeight);
});

$(window).resize(function() {
  if($(window).width() < 992) {
      $('.skill-content').removeClass('w-50');
  } else {
      $('.skill-content').removeClass('w-50').addClass('w-50');
  }
});

// Form range
$('.form-range').change(function(e) {
    let skill_prof_item_id = $(this).attr('data-item-id');
    $('#skill-prof-level-' + skill_prof_item_id).html($(this).val());
});

// Form
$('#form-skill').change(function(e){
    $('.btn-form-save').removeClass('disabled');
});

// Skill
var item_count = parseInt($("[name='count']").val());
$('.btn-add-item').click(function(e){
    e.preventDefault();
    add_item(item_count);
    $('.btn-remove-item').click(function(e){
        e.preventDefault();
        let get_count = $(this).attr('data-count');
        $('#skill-list-item-' + get_count).remove();
    });
});
$('.btn-skill-delete').click(function(e){
    e.preventDefault();
    let item_id = $(this).attr('data-item-id');
    let skill_id = $(this).attr('data-skill-id');
      Swal.fire({
          title: 'Apakah anda yakin?',
          icon: 'warning',
          showCancelButton: true,
          cancelButtonText: 'Batalkan',
          cancelButtonColor: '#666',
          confirmButtonColor: '#dc3545',
          confirmButtonText: "Hapus"
          }).then((result) => {
          if (result.isConfirmed) {
              window.location.href = '/wizard/skill/delete/' + skill_id;
          }
      })
});
$("[name='portfolio_image']").change(function(e) {
    let modal = $('#modal-portfolio-new');
    let reader = new FileReader();
    reader.onload = (e) => { 
        $('#portfolio_preview').attr('src', e.target.result); 
    }
    reader.readAsDataURL(this.files[0]); 

    let get_file = $(this).val();
    var file = $(this)[0].files[0];
    $('#modal-portfolio-submit').removeClass('disabled');
    $("[name='title']").val(file.name);
    modal.modal('show');
    $('.modal-portfolio-cancel').click(function(){ $('#form-portfolio').trigger("reset").unbind(); }); // cancel
});
// portfolio
$('.portfolio-item-edit').click(function(){
    $(document.body).css({'cursor' : 'wait'});
    let portfolio_id = $(this).attr('data-id');
    let modal = $('#modal-portfolio-edit');
    formData = { action: "edit_portfolio", portfolio_id: portfolio_id, }
    $.ajax({
        type: "POST",
        url: "/ajax/cv",
        data: formData,
        dataType: 'JSON',
        success: function (data) {
            if(data.success == true) {
                $('#portfolio-edit-preview').html('<img src="../img/portfolios/' + data.portfolio.image + '" class="img-fluid"/>');
                $('[name="edit-portfolio_id"]').val(data.portfolio.id);
                $('[name="edit-title"]').val(data.portfolio.title);
                $('[name="edit-category"]').val(data.portfolio.category);
                $('[name="edit-description"]').val(data.portfolio.description);
                $('#modal-portfolio-delete').attr('href', '/delete/portfolio/' + data.portfolio.id);
                modal.modal('show');
            } else {
                errorMessage(data.message);
            }
        }, error:function(data) {
            errorMessage('Terdapat kesalahan')
        }, complete:function() {
            $(document.body).css({'cursor' : 'default'});
        }
    });
});

function add_item(count) {
    $('.skill-container-new').append(
        '<div id="skill-list-item-'+ count +'" class="d-flex flex-remove-md skill-list-item card bg-white py-3 px-4 shadow-sm mb-4">' +
            '<div class="w-100 d-flex justify-content-between mb-1"><span class="text-primary">Daftar keterampilan baru</span><button type="button" class="btn-close btn-remove-item btn-sm" aria-label="Close" data-count="'+ count +'"></button></div>' +
            '<div class="form-group w-100 d-flex flex-remove-md mb-3">' +
                '<div class="col mb-2">' +
                    '<label for="skill-'+ count +'" class="form-label text-muted fs-11">Jenis keterampilan</label>' +
                    '<input type="text" class="form-control" name="skill-'+ count +'" placeholder="" value="" required>' +
                '</div>' +
                '<span class="remove-md">&ensp;&ensp;</span>' +
                '<div class="col mb-2">' +
                    '<label for="proficiency-'+ count +'" class="form-label text-muted fs-11">Tingkat kemahiran</label>' +
                    '<div class="d-flex">' +
                        '<span class="fs-11 text-danger me-3">Pemula</span>' +
                        '<input type="range" name="proficiency-'+ count +'" class="form-range col" data-item-id="'+ count +'" min="1" max="10" step="1">' +
                        '<span class="fs-11 text-primary ms-3">Expert</span>' +
                    '</div>' +
                    '<span class="fs-11 text-muted">Level :</span> <span id="skill-prof-level-'+ count +'" class="fs-11 fw-bold skill-prof-level">6</span>' +
                '</div>' +
            '</div>' +
        '</div>'
    );
    item_count++;
    // Form range
    $('.form-range').change(function(e) {
        let skill_prof_item_id = $(this).attr('data-item-id');
        $('#skill-prof-level-' + skill_prof_item_id).html($(this).val());
    });
}

</script>
@endpush