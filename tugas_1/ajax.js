$(document).ready(function () {
    $("#loadContactBtn").click(function () {
        $.ajax({
            url: "index.php?action=contact",
            method: "GET",
            dataType: "json",
            success: function (response) {
                $("#contactResult").text(response.message);
            },
            error: function () {
                $("#contactResult").text("Gagal memuat data kontak.");
            }
        });
    });
});