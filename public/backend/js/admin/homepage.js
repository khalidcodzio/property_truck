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
    
    initCkeditor();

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

$("#kt_site_setting_scripts_form").submit(function(event) {
    event.preventDefault();

    initCkeditor();

    url = $(this).attr('action');
    formData = $(this).serialize();

    $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',
        data: formData,
        beforeSend: function() {
            $(".text-danger").html('');
            $("#kt_site_setting_scripts_submit .indicator-label").hide();
            $("#kt_site_setting_scripts_submit .indicator-progress").show();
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

            $("#kt_site_setting_scripts_submit .indicator-label").show();
            $("#kt_site_setting_scripts_submit .indicator-progress").hide();
        },
        error: function (xhr, status, error) {
            // Handle any errors that occur during the request.
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
    })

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

$("#kt_site_setting_social_form").submit(function(event) {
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
            $("#kt_site_setting_social_submit .indicator-label").hide();
            $("#kt_site_setting_social_submit .indicator-progress").show();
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

            $("#kt_site_setting_social_submit .indicator-label").show();
            $("#kt_site_setting_social_submit .indicator-progress").hide();
        },
        error: function (xhr, status, error) {
            // Handle any errors that occur during the request.
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
    })

});

$("#kt_site_setting_smtp_form").submit(function(event) {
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
            $("#kt_site_setting_smtp_submit .indicator-label").hide();
            $("#kt_site_setting_smtp_submit .indicator-progress").show();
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

            $("#kt_site_setting_smtp_submit .indicator-label").show();
            $("#kt_site_setting_smtp_submit .indicator-progress").hide();
        },
        error: function (xhr, status, error) {
            // Handle any errors that occur during the request.
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
    })

});

$("#kt_customer_annoucement_bar_form").submit(function(event) {
    event.preventDefault();
    
    initCkeditor();

    url = $(this).attr('action');
    formData = $(this).serialize();

    $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',
        data: formData,
        beforeSend: function() {
            $(".text-danger").html('');
            $("#kt_customer_annoucement_bar_submit .indicator-label").hide();
            $("#kt_customer_annoucement_bar_submit .indicator-progress").show();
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

            $("#kt_customer_annoucement_bar_submit .indicator-label").show();
            $("#kt_customer_annoucement_bar_submit .indicator-progress").hide();
        },
        error: function (xhr, status, error) {
            // Handle any errors that occur during the request.
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
    })

});

// $("#kt_customer_stories_form").submit(function(event) {
//     event.preventDefault();

//     // Ensure CKEditor updates the underlying form field before submission
//     initCkeditor();

//     url = $(this).attr('action');
//     //formData = $(this).serialize();

//     formData = $(this).serialize();

//     $.ajax({
//         url: url,
//         type: 'POST',
//         dataType: 'json',
//         data: formData,
//         beforeSend: function() {
//             $(".text-danger").html('');
//             $("#kt_customer_stories_submit .indicator-label").hide();
//             $("#kt_customer_stories_submit .indicator-progress").show();
//         },
//         success: function (res) {
//             if (res.error == true) {
//                 if (res.eType == 'field') {
//                     $.each(res.errors, function(index, val) {
//                         var newStr = index.replaceAll(".", "_");
//                         var formID = "#kt_customer_stories_form";
//                         $(formID).find("#" + newStr + "Err").html(val);
//                     });
//                 } else {
//                     toastr.error(res.msg);
//                 }
//             } else {
//                 toastr.success(res.msg);
//             }

//             $("#kt_customer_stories_submit .indicator-label").show();
//             $("#kt_customer_stories_submit .indicator-progress").hide();
//         },
//         error: function (xhr, status, error) {
//             // Handle any errors that occur during the request.
//             var errorMessage = xhr.responseJSON;
//             toastr.error(errorMessage.message);
//         }
//     })

// });

$("#kt_customer_stories_form").submit(function(event) {
    event.preventDefault();

    // Ensure CKEditor updates before serialization
    initCkeditor();

    // Add a small delay to ensure CKEditor content updates
    setTimeout(() => {
        let url = $(this).attr('action');
        let formData = $(this).serialize(); // Serialize after CKEditor updates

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
                if (res.error === true) {
                    if (res.eType === 'field') {
                        $.each(res.errors, function(index, val) {
                            let newStr = index.replaceAll(".", "_");
                            let formID = "#kt_customer_stories_form";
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
                let errorMessage = xhr.responseJSON;
                toastr.error(errorMessage.message);
            }
        });
    }, 100); // Delay of 100ms to ensure CKEditor updates
});