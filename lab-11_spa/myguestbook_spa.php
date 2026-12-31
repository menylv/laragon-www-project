<!DOCTYPE html>
<html>

<head>

    <title>Ajax</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>

    <h1>Manage MyGuestBook</h1>

    <div id="form">

        <form id="theform">

            Name :
            <input type="text" name="name" size="40">

            <br>

            Email :
            <input type="text" name="email" size="25">

            <br>

            Comment :

            <br>

            <textarea name="comment" cols="30" rows="8"></textarea>

            <br>

            <input type="hidden" name="id">

            <input type="button" id="submit"
                value="Add a New Comment">

            <input type="button" id="update"
                value="Edit This Comment">

            <input type="button" id="cancel"
                value="Cancel">

            <input type="button" id="reset"
                value="Reset">

        </form>

    </div>

    <h1>List of Comments</h1>

    <div id="listing"></div>


    <script type="text/javascript">

        $(document).ready(function() {

            // API URL
            const apiURL = "../lab-11/guestbook_api/";

            hideUpdateButtons();
            listing();


            // DELETE COMMENT
            $("#listing").on("click", ".delete", function() {

                if (!confirm("Delete this entry?")) {
                    return;
                }

                $.ajax({

                    type: "DELETE",

                    url: apiURL + $(this).val(),

                    beforeSend: function(xhr) {

                        $("#listing").html(
                            "<img src='ajax.gif'>"
                        );

                    },

                    success: function(result) {

                        listing();
                        hideUpdateButtons();
                        resetForm($("#theform"));

                    },

                    error: function(xhr, status) {

                        $("#listing").text(xhr.responseText);

                    }

                });

            });


            // CANCEL BUTTON
            $("#cancel").click(function() {

                hideUpdateButtons();
                resetForm($("#theform"));

            });


            // UPDATE COMMENT
            $("#update").click(function() {

                var data = $("#theform").serialize();

                $.ajax({

                    type: "PUT",

                    data: data,

                    url: apiURL + $("[name=id]").val(),

                    beforeSend: function(xhr) {

                        $("#listing").html(
                            "<img src='ajax.gif'>"
                        );

                    },

                    success: function(result) {

                        listing();
                        hideUpdateButtons();
                        resetForm($("#theform"));

                    },

                    error: function(xhr, status) {

                        $("#listing").text(xhr.responseText);

                    }

                });

            });


            // EDIT BUTTON
            $("#listing").on("click", ".edit", function() {

                $.ajax({

                    type: "GET",

                    url: apiURL + $(this).val(),

                    success: function(result) {

                        $("[name=name]").val(result.user);
                        $("[name=email]").val(result.email);
                        $("[name=comment]").val(result.comment);
                        $("[name=id]").val(result.id);

                        $("#update").show();
                        $("#cancel").show();
                        $("#submit").hide();

                    },

                    error: function(xhr, status) {

                        $("#listing").text(xhr.responseText);

                    }

                });

            });


            // ADD NEW COMMENT
            $("#submit").click(function() {

                var data = $("#theform").serialize();

                $.ajax({

                    type: "POST",

                    data: data,

                    url: apiURL,

                    beforeSend: function(xhr) {

                        $("#listing").html(
                            "<img src='ajax.gif'>"
                        );

                    },

                    success: function(result) {

                        listing();
                        resetForm($("#theform"));

                    },

                    error: function(xhr, status) {

                        $("#listing").text(xhr.responseText);

                    }

                });

            });


            // RESET BUTTON
            $("#reset").click(function() {

                resetForm($("#theform"));
                hideUpdateButtons();

            });


            // DISPLAY ALL COMMENTS
            function listing() {

                $.ajax({

                    type: "GET",

                    cache: false,

                    url: apiURL,

                    beforeSend: function(xhr) {

                        $("#listing").html(
                            "<img src='ajax.gif'>"
                        );

                    },

                    success: function(result) {

                        var table = $("<table>").attr("border", "1");

                        var header = $("<tr>");

                        header.append("<th>ID</th>");
                        header.append("<th>Name</th>");
                        header.append("<th>Email</th>");
                        header.append("<th>Date</th>");
                        header.append("<th>Time</th>");
                        header.append("<th>Comment</th>");
                        header.append("<th>Action</th>");

                        table.append(header);

                        $.each(result, function(index, rowdata) {

                            var row = $("<tr>");

                            row.append($("<td>").text(rowdata.id));
                            row.append($("<td>").text(rowdata.user));
                            row.append($("<td>").text(rowdata.email));
                            row.append($("<td>").text(rowdata.postdate));
                            row.append($("<td>").text(rowdata.posttime));
                            row.append($("<td>").text(rowdata.comment));

                            var action = $("<td>");

                            var editButton = $("<button>")
                                .addClass("edit")
                                .val(rowdata.id)
                                .text("Edit");

                            var deleteButton = $("<button>")
                                .addClass("delete")
                                .val(rowdata.id)
                                .text("Delete");

                            action.append(editButton);
                            action.append(deleteButton);

                            row.append(action);

                            table.append(row);

                        });

                        $("#listing").empty().append(table);

                    },

                    error: function(xhr, status) {

                        $("#listing").text(xhr.responseText);

                    }

                });

            }


            // HIDE UPDATE BUTTONS
            function hideUpdateButtons() {

                $("#update").hide();
                $("#cancel").hide();
                $("#submit").show();

            }


            // RESET FORM
            function resetForm($form) {

                $form.find(
                    "input:text, input:hidden, textarea"
                ).val("");

                $form.find(
                    "input:radio, input:checkbox"
                ).prop("checked", false);

            }

        });

    </script>

</body>

</html>