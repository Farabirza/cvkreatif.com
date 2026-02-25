
$('#form-certif-training').submit(function(e){
    e.preventDefault();
    $('#modal-certif-file').html('<div class="spinner"></div>'); // show loading
    $('#modal-certif-submit').addClass('disabled');
    
    let get_file = $("[name='pdf_file']")[0].files;
    if(get_file.length > 0) {
        var fileToLoad = get_file[0];
        var fileReader = new FileReader();
        var base64;
        fileReader.onload = function(fileLoadedEvent) {
            base64 = fileLoadedEvent.target.result;
            console.log(base64);
        };
        fileReader.readAsDataURL(fileToLoad);
    }
    var formData = {
        action: 'new_certif_training',
        pdf_file: pdf_file,
        title: $("[name='title']").val(),
        category: $("[name='category']").val(),
        description: $("[name='description']").val(),
    };
    var formData = new FormData(this);
    $.ajax({
        type: "POST",
        url: "/ajax/cv",
        data: formData,
        dataType: 'JSON',
        success: function (data) {
            if(data.success == true) {
                successMessage(data.message);
            } else {
                errorMessage(data.message);
            }
        }, error:function(data) {
            errorMessage('Terdapat kesalahan')
        }, complete:function(data) {
            $('#modal-certif-training').modal('hide');
        }
    });
    $('.modal-certif-cancel').click(function(){ $('#form-certif-training').trigger("reset").unbind(); }); // cancel
});

// convert to base 64
function convertToBase64() {
    //Read File
    var selectedFile = document.getElementById("inputFile").files;
    //Check File is not Empty
    if (selectedFile.length > 0) {
        // Select the very first file from list
        var fileToLoad = selectedFile[0];
        // FileReader function for read the file.
        var fileReader = new FileReader();
        var base64;
        // Onload of file read the file content
        fileReader.onload = function(fileLoadedEvent) {
            base64 = fileLoadedEvent.target.result;
            // Print data in console
            console.log(base64);
        };
        // Convert data to base64
        fileReader.readAsDataURL(fileToLoad);
    }
}