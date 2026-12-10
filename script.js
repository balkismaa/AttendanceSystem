
$(document).ready(function() {

    $("#studentName").keyup(function() {

        var name = $(this).val();

        if (name == "") {
            $("#result").html("");
        }
        else {

            $.ajax({

                url: "search_students.php",
                type: "GET",
                data: { name: name },

                success: function(response) {
                    $("#result").html(response);
                }

            });

        }

    });

});
