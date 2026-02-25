@extends('layouts.master_dashboard')

@push('css-styles')
<style>
@media (max-width: 768px) {
    table { font-size: .8rem; }
}
</style>
@endpush

@section('content')

<section id="section-content" class="bg-light">
    <div class="container">
        <!------------------------------- row start ------------------------->
        <div class="row mb-4">
            <!-- Form Dashboard skill Start -->
            <div class="col-md-12 card bg-white p-4 shadow-sm">
                <div class="mb-4">
                    <h3 class="fw-bold ps-3 border-start border-primary border-5 mb-0">Keterampilan</h3>
                </div>
                
                <!-- table skill start -->
                <table id="table-skill" class="table table-striped align-middle mb-3">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Jenis keterampilan</th>
                            <th>Tingkat kemahiran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        @forelse($skills as $skill)
                        <tr>
                            <td>{{$i}}</td>
                            <td>{{$skill->name}}</td>
                            <td class="pe-4">
                                <div class="progress"><div class="progress-bar popper" role="progressbar" aria-label="Animated striped example" aria-valuenow="{{$skill->proficiency}}0" aria-valuemin="0" aria-valuemax="100" style="width: {{$skill->proficiency}}0%" title="{{$skill->proficiency}} / 10"></div></div>
                            </td>
                            <td class="d-flex flex-wrap">
                                <span class="btn btn-success btn-sm d-flex align-items-center btn-skill-edit fs-10" data-skill-id="{{$skill->id}}"><i class="bx bx-edit-alt me-1"></i>Edit</span>
                            </td>
                        </tr>
                        <?php $i++; ?>
                        @empty
                        <tr><td colspan="4" class="text-center">Data tidak ditemukan</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <p class="mb-0 d-flex">
                    <span class="btn btn-primary btn-sm d-flex align-items-center btn-skill-add"><i class="bx bx-plus me-1"></i> Tambahkan</span>
                </p>
                <!-- table skill end -->

            </div>
            <!-- Form Dashboard skill End -->
        </div>
        <!------------------------------- row end ------------------------->

    </div>
</section>

<!-- Modal skill Add -->
<div class="modal fade" id="modal-skill-add" aria-hidden="true"> 
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center"><i class='bx bx-plus me-2'></i><span>Tambahkan keterampilan</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/dashboard/add/skill" id="form-skill-add" method="POST">
            @csrf
            <div class="modal-body fs-10">
                <div class="col mb-3 form-floating">
                    <input type="text" class="form-control form-control-sm" name="add-name" placeholder="Keterampilan" value="" required>
                    <label for="add-name" class="form-label">Jenis keterampilan</label>
                </div>
                <div class="col mb-2">
                    <label for="add-proficiency" class="form-label fs-11">Tingkat kemahiran</label>
                    <div class="d-flex">
                        <span class="fs-11 text-danger me-3">Pemula</span>
                        <input type="range" name="add-proficiency" class="form-range col" min="1" max="10" step="1" required>
                        <span class="fs-11 text-primary ms-3">Expert</span>
                    </div>
                    <span class="fs-11 text-muted">Level :</span> <span id="add-skill-prof-level" class="fs-11 fw-bold skill-prof-level">6</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm mr-4" data-bs-dismiss="modal" aria-label="Close"><i class='bx bx-arrow-back'></i> Batalkan</button>
                <button type="submit" class="btn btn-primary btn-sm"><i class='bx bx-plus' ></i> Tambahkan</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal skill Add end -->

<!-- Modal skill edit start -->
<div class="modal fade" id="modal-skill-edit" aria-hidden="true"> 
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center"><i class='bx bx-edit-alt me-2'></i><span>Edit keterampilan</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="/dashboard/update/skill" id="form-skill-edit" method="POST">
            @csrf
            <input type="hidden" name="edit-skill_id" val=""/>
            <div class="modal-body fs-10">
                <div class="col mb-3 form-floating">
                    <input type="text" class="form-control form-control-sm" name="edit-name" placeholder="Keterampilan" value="" required>
                    <label for="edit-name" class="form-label">Jenis keterampilan</label>
                </div>
                <div class="col mb-2">
                    <label for="edit-proficiency" class="form-label fs-11">Tingkat kemahiran</label>
                    <div class="d-flex">
                        <span class="fs-11 text-danger me-3">Pemula</span>
                        <input type="range" name="edit-proficiency" class="form-range col" min="1" max="10" step="1" required>
                        <span class="fs-11 text-primary ms-3">Expert</span>
                    </div>
                    <span class="fs-11 text-muted">Level :</span> <span id="edit-skill-prof-level" class="fs-11 fw-bold skill-prof-level">6</span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm mr-4" data-bs-dismiss="modal" aria-label="Close"><i class='bx bx-arrow-back'></i> Batalkan</button>
                <a href="" type="button" class="btn btn-danger btn-sm btn-warn-delete btn-delete-skill"><i class='bx bx-trash-alt' ></i> Hapus</a>
                <button type="submit" class="btn btn-primary btn-sm"><i class='bx bx-edit-alt' ></i> Update</button>
            </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal skill edit end -->

@endsection

@push('scripts')
<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$('.btn-skill-add').click(function(){ $('#modal-skill-add').modal('show'); });
$('.btn-skill-edit').click(function(){
    var skill_id = $(this).attr('data-skill-id');
    var formData = { 
        action: 'edit_skill', skill_id: skill_id,
    };
    $.ajax({
        type: "POST",
        url: "/ajax/dashboard",
        data: formData,
        dataType: 'JSON',
        success: function (data) {
            $('.btn-delete-skill').attr('href', '/dashboard/delete/skill/'+skill_id);
            $('[name="edit-skill_id"]').val(skill_id);
            $('[name="edit-name"]').val(data.skill.name);
            $('[name="edit-proficiency"]').val(data.skill.proficiency);
            $('#edit-skill-prof-level').html(data.skill.proficiency);
            $('#modal-skill-edit').modal('show');
        }, error:function(data) {
            errorMessage('Terdapat kesalahan');
        },
    });
});

// Form range
$('[name="add-proficiency"]').change(function(e) {
    $('#add-skill-prof-level').html($(this).val());
});
$('[name="edit-proficiency"]').change(function(e) {
    $('#edit-skill-prof-level').html($(this).val());
});

$(document).ready(function(){ 
    $('.nav-link').removeClass('active'); $('#link-edit').addClass('active'); $('#link-edit_skill').addClass('active'); $('#submenu-edit').addClass('show'); // nav-link active
});
</script>
@endpush