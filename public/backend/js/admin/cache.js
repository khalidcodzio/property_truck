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

const purgeCache = () => {
    url = $(this).attr('action');

    $.ajax({
        url: cacheUrl,
        type: 'GET',
        dataType: 'json',
        beforeSend: function() {
            $("#cacheTitle").html('Clearing...');
        },
        success: function (res) {
            if (res.error == true) {
                toastr.error(res.msg);
            } else {
                toastr.success(res.msg);
            }

            $("#cacheTitle").html('Purge Cache');
        },
        error: function (xhr, status, error) {
            // Handle any errors that occur during the request.
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
    })
}