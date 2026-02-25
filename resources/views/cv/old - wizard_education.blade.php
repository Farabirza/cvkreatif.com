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
        <form id="form-education" method="POST" class="mb-5">

        <div class="row align-items-center mb-3"> <!-- row start -->
            <div class="col-md-12 mb-4">
                <h3 class="fw-bold ps-3 fs-32 bl-darkblue-md">Riwayat Pendidikan</h3>
            </div>
            <div class="col-md-12"> <!-- col form start -->

            <!-- education history start -->
            <div class="edu-container">
                <?php $i = 1; ?>
                @forelse($educations as $edu)
                <div id="edu-list-item-{{$i}}" class="d-flex flex-remove-md list-item card bg-white p-4 shadow-sm mb-4"> <!-- item --> 
                    <input type="hidden" name="education_id-{{$i}}" value="{{$edu->id}}">
                    <div class="form-group col">
                        <div class="d-flex mb-2 flex-remove-md">
                            <div class="d-flex col align-middle align-items-center mb-2">
                                <div class="form-floating col">
                                    <input type="number" class="form-control form-control-sm" name="year_start-{{$i}}" placeholder="year from" value="{{ $edu->year_start }}" required>
                                    <label for="year_start-{{$i}}" class="form-label">Tahun masuk</label>
                                </div>
                                <span>&ensp;-&ensp;</span>
                                <div class="form-floating col">
                                    <input type="number" class="form-control form-control-sm" name="year_end-{{$i}}" placeholder="year to" value="{{ $edu->year_end }}">
                                    <label for="year_end-{{$i}}" class="form-label">Tahun lulus*</label>
                                </div>
                            </div>
                            <span class="remove-md">&ensp;</span>
                            <div class="form-floating col mb-1">
                                <input type="text" class="form-control form-control-sm" name="institution-{{$i}}" placeholder="education history" value="{{ $edu->institution }}" required>
                                <label for="institution-{{$i}}" class="form-label">Institusi pendidikan</label>
                            </div>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control form-control-sm" name="major-{{$i}}" placeholder="education history" value="{{ $edu->major }}" required>
                            <label for="major-{{$i}}" class="form-label">Program Studi</label>
                        </div>
                        <div class="text-end">
                            <button type="button" class="btn btn-outline-danger btn-sm btn-education-delete mb-1" data-item-id="{{$i}}" data-education-id="{{$edu->id}}"><i class='bx bx-trash-alt' ></i> Hapus</button>
                        </div>
                    </div>
                </div> <!-- item end -->
                <?php $i++; ?>
                @empty
                <div id="edu-list-item-{{$i}}" class="d-flex flex-remove-md list-item card bg-white p-4 shadow-sm mb-4"> <!-- item --> 
                    <input type="hidden" name="education_id-{{$i}}" value="">
                    <div class="form-group col">
                        <div class="d-flex mb-2 flex-remove-md">
                            <div class="d-flex col align-middle align-items-center mb-2">
                                <div class="form-floating col">
                                    <input type="number" class="form-control form-control-sm" name="year_start-{{$i}}" placeholder="year from" value="{{ old('year_start-'.$i) }}" required>
                                    <label for="year_start-{{$i}}" class="form-label">Tahun masuk</label>
                                </div>
                                <span>&ensp;-&ensp;</span>
                                <div class="form-floating col">
                                    <input type="number" class="form-control form-control-sm" name="year_end-{{$i}}" placeholder="year to" value="{{ old('year_end-'.$i) }}">
                                    <label for="year_end-{{$i}}" class="form-label">Tahun lulus*</label>
                                </div>
                            </div>
                            <span class="remove-md">&ensp;</span>
                            <div class="form-floating col mb-1">
                                <input type="text" class="form-control form-control-sm" name="institution-{{$i}}" placeholder="education history" value="{{ old('institution-'.$i) }}" required>
                                <label for="institution-{{$i}}" class="form-label">Institusi pendidikan</label>
                            </div>
                        </div>
                        <div class="form-floating mb-1">
                            <input type="text" class="form-control form-control-sm" name="major-{{$i}}" placeholder="education history" value="{{ old('major-'.$i) }}" required>
                            <label for="major-{{$i}}" class="form-label">Program Studi</label>
                        </div>
                    </div>
                </div> <!-- item end -->
                <?php $i++; ?>
                @endforelse

            </div>
            <div class="edu-container-new"></div>
            <div class="mb-4">
                <div class="mb-4"><span class="text-muted fs-11 fst-italic">*Kosongkan tahun lulus apabila masih aktif</span></div>
                <div class="col text-center"><button type="button" class="btn btn-outline-primary w-100 btn-add-edu"><i class='bx bx-add-to-queue'></i> Tambahkan list</button></div>
            </div>
            <!-- education history end -->

            </div> <!-- col form end -->
        </div> <!-- row end -->

        <div class="row"> <!-- row start -->
            <!-- form button -->
            <hr class="mb-3"/>
            <div class="form-group d-flex justify-content-end">
                <input type="hidden" name="count" value="{{$i}}">
                <button type="submit" class="btn btn-success me-2 disabled btn-form-save"><i class='bx bxs-save' ></i> Simpan</button>
            </div>
            <!-- form button end -->
        </div> <!-- row end -->

        </form>
        <!-------- form end -------->

        <div class="row"> <!-- row start -->
            <!-- form button -->
            <hr class="mb-3"/>
            <div class="form-group d-flex justify-content-end">
                <a href="/wizard/profile?from=40" class="btn btn-secondary me-2"><i class='bx bx-left-arrow-alt' ></i> Sebelumnya</a>
                <a href="/wizard/experience?from=40" class="btn btn-primary me-2"><i class='bx bx-right-arrow-alt' ></i> Selanjutnya</a>
            </div>
            <!-- form button end -->
        </div> <!-- row end -->

    </div>
</section>


@endsection

@push('scripts')
<script>
var user_id = '{{Auth::user()->id}}';
$(document).ready(function(){
    // Progressbar
    $('.progress-list').removeClass('progress-list-active');
    $('#progress-list-edu').addClass('progress-list-active');
    $('.progress-bar').css('width','40%').attr('aria-valuenow','40');

});

// Form
$('#form-education').change(function(e){
    $('.btn-form-save').removeClass('disabled');
});

// education history
var edu_item_count = parseInt($("[name='count']").val());
$('.btn-add-edu').click(function(e){
    e.preventDefault();
    add_edu_item(edu_item_count);
    edu_item_count++;
    $('.btn-remove-item').click(function(e){
        e.preventDefault();
        let get_count = $(this).attr('data-count');
        $('#edu-list-item-' + get_count).remove();
    });
});
$('.btn-education-delete').click(function(e){
    e.preventDefault();
    let item_id = $(this).attr('data-item-id');
    let education_id = $(this).attr('data-education-id');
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
              window.location.href = '/wizard/education/delete/' + education_id;
          }
      })
});
function add_edu_item(count) {
    var edu_container_new = $('.edu-container-new');
    edu_container_new.append(
        '<div id="edu-list-item-'+ count +'" class="d-flex flex-remove-md list-item card bg-white p-4 shadow-sm mb-4">' +
            '<input type="hidden" name="education_id-'+ count +'" value="">' +
            '<div class="w-100 d-flex justify-content-between mb-3"><span class="text-primary">Riwayat baru</span><button type="button" class="btn-close btn-remove-item btn-sm" aria-label="Close" data-count="'+ count +'"></button></div>' +
            '<div class="form-group col mb-3">' +
                '<div class="d-flex mb-2 flex-remove-md">' +
                    '<div class="d-flex col align-middle align-items-center mb-2">' +
                        '<div class="form-floating col">' +
                            '<input type="number" class="form-control form-control-sm" name="year_start-'+ count +'" placeholder="year from" value="" required>' +
                            '<label for="year_start-'+ count +'" class="form-label">Tahun masuk</label>' +
                        '</div>' +
                        '<span>&ensp;-&ensp;</span>' +
                        '<div class="form-floating col">' +
                            '<input type="number" class="form-control form-control-sm" name="year_end-'+ count +'" placeholder="year to" value="">' +
                            '<label for="year_end-'+ count +'" class="form-label">Tahun lulus*</label>' +
                        '</div>' +
                    '</div>' +
                    '<span class="remove-md">&ensp;</span>' +
                    '<div class="form-floating col mb-1">' +
                        '<input type="text" class="form-control form-control-sm" name="institution-'+ count +'" placeholder="education history" value="" required>' +
                        '<label for="institution-'+ count +'" class="form-label">Institusi pendidikan</label>' +
                    '</div>' +
                '</div>' +
                '<div class="form-floating mb-1">' +
                    '<input type="text" class="form-control form-control-sm" name="major-'+ count +'" placeholder="education history" value="" required>' +
                    '<label for="major-'+ count +'" class="form-label">Program Studi</label>' +
                '</div>' +
            '</div>' +
        '</div>'
    );
    resize_control();
}

function resize_control () {
    if($(window).width() < 992) {
        $('.flex-remove-md').removeClass('d-flex');
    } else {
        $('.flex-remove-md').removeClass('d-flex').addClass('d-flex');
    }
}

</script>
<script src="{{ asset('/js/ajax_wizard.js') }}"></script>
@endpush