toastr.options = {
  "closeButton": true,
  "debug": false,
  "newestOnTop": true,
  "progressBar": true,
  "preventDuplicates": false,
  "onclick": null,
  "showDuration": "300",
  "hideDuration": "1000",
  "timeOut": "5000",
  "extendedTimeOut": "1000",
  "showEasing": "swing",
  "hideEasing": "linear",
  "showMethod": "fadeIn",
  "hideMethod": "fadeOut"
};

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$("#kt_site_setting_general_details_form").submit(function(event) {
    event.preventDefault();

    url = $(this).attr('action');
    formData = $(this).serialize();

    $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',
        data: formData,
        beforeSend: function() {
            $(".text-danger").html('');
            $("#kt_site_setting_general_details_submit .indicator-label").hide();
            $("#kt_site_setting_general_details_submit .indicator-progress").show();
        },
        success: function (res) {
            if (res.error == true) {
                if (res.eType == 'field') {
                    $.each(res.errors, function(index, val) {
                        $("#"+index+"Err").html(val);
                    });
                    
                    toastr.error(res.msg);

                } else {
                    toastr.error(res.msg);
                }
            } else {
                toastr.success(res.msg);
            }

            $("#kt_site_setting_general_details_submit .indicator-label").show();
            $("#kt_site_setting_general_details_submit .indicator-progress").hide();
        },
        error: function (xhr, status, error) {
            // Handle any errors that occur during the request.
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
    })

});

$("#kt_about_section2_form").submit(function(event) {
    event.preventDefault();

    // Ensure CKEditor updates before serialization
    initCkeditor();

    setTimeout(() => {
        url = $(this).attr('action');
        formData = $(this).serialize();

        $.ajax({
            url: url,
            type: 'POST',
            dataType: 'json',
            data: formData,
            beforeSend: function() {
                $(".text-danger").html('');
                $("#kt_about_section2_form_submit .indicator-label").hide();
                $("#kt_about_section2_form_submit .indicator-progress").show();
            },
            success: function (res) {
                if (res.error == true) {
                    if (res.eType == 'field') {
                        $.each(res.errors, function(index, val) {
                            $("#kt_about_section2_form #"+index+"Err").html(val);
                        });

                        toastr.error(res.msg);

                    } else {
                        toastr.error(res.msg);
                    }
                } else {
                    toastr.success(res.msg);
                }

                $("#kt_about_section2_form_submit .indicator-label").show();
                $("#kt_about_section2_form_submit .indicator-progress").hide();
            },
            error: function (xhr, status, error) {
                // Handle any errors that occur during the request.
                var errorMessage = xhr.responseJSON;
                toastr.error(errorMessage.message);
            }
        })
    }, 100)

});

$("#kt_about_section4_form").submit(function(event) {
    event.preventDefault();


    // Ensure CKEditor updates before serialization
    initCkeditor();

    setTimeout(() => {
        url = $(this).attr('action');
        formData = $(this).serialize();

        $.ajax({
            url: url,
            type: 'POST',
            dataType: 'json',
            data: formData,
            beforeSend: function() {
                $(".text-danger").html('');
                $("#kt_about_section4_form_submit .indicator-label").hide();
                $("#kt_about_section4_form_submit .indicator-progress").show();
            },
            success: function (res) {
                if (res.error == true) {
                    if (res.eType == 'field') {
                        $.each(res.errors, function(index, val) {
                            let formattedIndex = index.replace(/\./g, "_");
                            $("#kt_about_section4_form #"+index+"Err").html(val);
                            $("#kt_about_section4_form #"+formattedIndex+"Err").html(val);
                        });

                        toastr.error(res.msg);

                    } else {
                        toastr.error(res.msg);
                    }
                } else {
                    toastr.success(res.msg);
                }

                $("#kt_about_section4_form_submit .indicator-label").show();
                $("#kt_about_section4_form_submit .indicator-progress").hide();
            },
            error: function (xhr, status, error) {
                // Handle any errors that occur during the request.
                var errorMessage = xhr.responseJSON;
                toastr.error(errorMessage.message);
            }
        })
    }, 100)

});

$("#kt_customer_stories_form").submit(function(event) {
    event.preventDefault();

    // Ensure CKEditor updates before serialization
    initCkeditor();

    setTimeout(() => {
        url = $(this).attr('action');
        formData = $(this).serialize();

        $.ajax({
            url: url,
            type: 'POST',
            dataType: 'json',
            data: formData,
            beforeSend: function() {
                $(".text-danger").html('');
                $("#kt_customer_stories_submit .indicator-label").hide();
                $("#kt_customer_stories_submit .indicator-progress").show();
            },
            success: function (res) {
                if (res.error == true) {
                    if (res.eType == 'field') {
                        $.each(res.errors, function(index, val) {
                            var newStr = index.replaceAll(".", "_");
                            var formID = "#kt_customer_stories_form";
                            $(formID).find("#" + newStr + "Err").html(val);
                        });

                        toastr.error(res.msg);
                        
                    } else {
                        toastr.error(res.msg);
                    }
                } else {
                    toastr.success(res.msg);
                }

                $("#kt_customer_stories_submit .indicator-label").show();
                $("#kt_customer_stories_submit .indicator-progress").hide();
            },
            error: function (xhr, status, error) {
                // Handle any errors that occur during the request.
                var errorMessage = xhr.responseJSON;
                toastr.error(errorMessage.message);
            }
        })
    }, 100)

});

$("#kt_metaData_form").submit(function(event) {
    event.preventDefault();

    url = $(this).attr('action');
    formData = $(this).serialize();

    $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',
        data: formData,
        beforeSend: function() {
            $(".text-danger").html('');
            $("#kt_metaData_submit .indicator-label").hide();
            $("#kt_metaData_submit .indicator-progress").show();
        },
        success: function (res) {
            if (res.error == true) {
                if (res.eType == 'field') {
                    $.each(res.errors, function(index, val) {
                        $("#"+index+"Err").html(val);
                    });

                    toastr.error(res.msg);

                } else {
                    toastr.error(res.msg);
                }
            } else {
                toastr.success(res.msg);
            }

            $("#kt_metaData_submit .indicator-label").show();
            $("#kt_metaData_submit .indicator-progress").hide();
        },
        error: function (xhr, status, error) {
            // Handle any errors that occur during the request.
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
    })

});