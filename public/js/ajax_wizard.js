
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Profile
$('#form-profile').submit(function(e){
    e.preventDefault();
    var data = {
        action: 'update_profile', 
        first_name: $("[name='first_name']").val(),
        last_name: $("[name='last_name']").val(),
        gender: $("[name='gender']").val(),
        birth_date: $("[name='birth_date']").val(),
        address_city: $("[name='address_city']").val(),
        address_province: $("[name='address_province']").val(),
        address_zip: $("[name='address_zip']").val(),
        profession: $("[name='profession']").val(),
        biodata: $("[name='biodata']").val(),
        prof_email: $("[name='prof_email']").val(),
        li_username: $("[name='li_username']").val(),
        li_url: $("[name='li_url']").val(),
        tw_username: $("[name='tw_username']").val(),
        tw_url: $("[name='tw_url']").val(),
        ig_username: $("[name='ig_username']").val(),
        ig_url: $("[name='ig_url']").val(),
        fb_username: $("[name='fb_username']").val(),
        fb_url: $("[name='fb_url']").val(),
        web_name: $("[name='web_name']").val(),
        web_url: $("[name='web_url']").val(),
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
});

// Education
$('#form-education').submit(function(e){
    e.preventDefault();
    var item_count = edu_item_count;
    if(item_count > 1) { item_count--; }
    for (let i = 1; i <= item_count; i++) { 
        var data = {
            action: 'update_education', 
            education_id: $("[name='education_id-"+i+"']").val(),
            year_start: $("[name='year_start-"+i+"']").val(),
            year_end: $("[name='year_end-"+i+"']").val(),
            institution: $("[name='institution-"+i+"']").val(),
            major: $("[name='major-"+i+"']").val(),
        }
        $.ajax({
            type: "POST",
            url: "/ajax/cv",
            data: data,
            dataType: 'JSON',
            success: function (data) {
            }, error:function(data) {
                // errorMessage('Terdapat kesalahan pada item ke-' + i);
                return false;
            }, complete:function(data) {
                if(i == item_count) {
                    successMessage("Riwayat pendidikan berhasil diperbaharui");
                    window.location.href = '/wizard/education/';
                }
            }
        });
    } // end for loop
});

// Education - certificate training
$("[name='certif_image']").change(function(e) {
    let modal = $('#modal-certif-training');
    let reader = new FileReader();
    reader.onload = (e) => { 
        $('#certif_preview').attr('src', e.target.result); 
    }
    reader.readAsDataURL(this.files[0]); 

    let get_file = $(this).val();
    var file = $(this)[0].files[0];
    $('#modal-certif-submit').removeClass('disabled');
    $("[name='title']").val(file.name);
    modal.modal('show');
    $('.modal-certif-cancel').click(function(){ $('#form-certif-training').trigger("reset").unbind(); }); // cancel
});
$('.certif-item-edit').click(function(){
    $(document.body).css({'cursor' : 'wait'});
    let certif_id = $(this).attr('data-id');
    let modal = $('#modal-certif-edit');
    formData = { action: "edit_certif_training", certif_id: certif_id, }
    $.ajax({
        type: "POST",
        url: "/ajax/cv",
        data: formData,
        dataType: 'JSON',
        success: function (data) {
            if(data.success == true) {
                $('#certif-edit-preview').html('<img src="../img/certificates/' + data.certificate.image + '" class="img-fluid"/>');
                $('[name="edit-certif_id"]').val(data.certificate.id);
                $('[name="edit-title"]').val(data.certificate.title);
                $('[name="edit-issued_by"]').val(data.certificate.issued_by);
                $('[name="edit-category"]').val(data.certificate.category);
                $('[name="edit-description"]').val(data.certificate.description);
                $('#modal-certif-delete').attr('href', '/delete/certif_training/' + data.certificate.id);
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

// Work history
$('#form-work_history').submit(function(e){
    e.preventDefault();
    var item_count = wh_item_count;
    if(item_count > 1) { item_count--; }
    for (let i = 1; i <= item_count; i++) { 
        var data = {
            action: 'update_work_history', 
            wh_id: $("[name='wh_id-"+i+"']").val(),
            month_start: $("[name='month_start-"+i+"']").find(":selected").val(),
            year_start: $("[name='year_start-"+i+"']").val(),
            month_end: $("[name='month_end-"+i+"']").find(":selected").val(),
            year_end: $("[name='year_end-"+i+"']").val(),
            work_place: $("[name='work_place-"+i+"']").val(),
            employment: $("[name='employment-"+i+"']").find(":selected").val(),
            role: $("[name='role-"+i+"']").val(),
            description: $("[name='description-"+i+"']").val(),
        }
        $.ajax({
            type: "POST",
            url: "/ajax/cv",
            data: data,
            dataType: 'JSON',
            success: function (data) {
                if(i == item_count) {
                    successMessage("Riwayat pekerjaan berhasil diperbaharui");
                    window.location.href = '/wizard/experience/';
                }
            }, error:function(data) {
                errorMessage('Terdapat kesalahan pada item ke-' + i);
                return false;
            }, complete:function(data) {
            }
        });
    } // end for loop
});

// Skill
$('#form-skill').submit(function(e){
    e.preventDefault();
    if(item_count > 1) { item_count--; }
    for (let i = 1; i <= item_count; i++) { 
        var data = {
            action: 'update_skill', 
            skill_id: $("[name='skill_id-"+i+"']").val(),
            skill: $("[name='skill-"+i+"']").val(),
            proficiency: $("[name='proficiency-"+i+"']").val(),
        }
        $.ajax({
            type: "POST",
            url: "/ajax/cv",
            data: data,
            dataType: 'JSON',
            success: function (data) {
                if(i == item_count) {
                    successMessage("Daftar keterampilan berhasil diperbaharui");
                    $('.btn-form-save').addClass('disabled');
                    window.location.href = '/wizard/skill/';
                }
            }, error:function(data) {
                errorMessage('Terdapat kesalahan pada item ke-' + i);
                return false;
            }, complete:function(data) {
            }
        });
    } // end for loop
});
