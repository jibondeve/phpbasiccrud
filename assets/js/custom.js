$("input#profile_photo_new").change(function (e) {
    let file_url = URL.createObjectURL(e.target.files[0]);

    $("img#preview_photo").attr("src", file_url);

});

$("input#profile_photo").change(function (e) {
    let file_url = URL.createObjectURL(e.target.files[0]);

    $("img#preview_photo").attr("src", file_url);

});





$("a#delete_user").click(function () {
    let confirmation = confirm('Are you sure??');
    if (confirmation == true) {
        return true;
    } else {
        return false;
    }


});