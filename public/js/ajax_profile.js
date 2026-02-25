
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$('input[name=profile-img]').change(function(e){
    var modal = $('#modal-crop');
    var image = document.getElementById('img-crop');
    var cropper;
    modal.modal('show');

    let reader = new FileReader();
    reader.onload = (e) => { 
        $('#img-crop').attr('src', e.target.result); 
    }
    reader.readAsDataURL(this.files[0]); 

    modal.on('shown.bs.modal', function () {
        cropper = new Cropper(image, {
        aspectRatio: 1, viewMode: 3, preview: '.cropper-preview',
        });
    }).on('hidden.bs.modal', function () {
        cropper.destroy();
        cropper = null;
    });
    $("#crop").click(function(){
        var canvas = cropper.getCroppedCanvas({
            width: 320,
            height: 320,
        });
        canvas.toBlob(function(blob) {
            url = URL.createObjectURL(blob);
            var reader = new FileReader();
            reader.readAsDataURL(blob); 
            reader.onloadend = function() {
                var base64data = reader.result; 
                $.ajax({
                    type: "POST",
                    url: "/ajax/profile",
                    data: { action: 'update_profile_img', profile_img: base64data },
                    dataType: "json",
                    success: function(data) {
                        modal.modal('hide');
                        successMessage('Foto profil anda berhasil diperbaharui');
                        location.reload();
                    }, error: function(data) {
                        errorMessage('Foto profil anda gagal diperbaharui');
                        return false;
                    }
                });
            }
        });
    });
});