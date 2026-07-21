// Set the options that I want
toastr.options = {
  "closeButton": true,
  "newestOnTop": true,
  "progressBar": true,
  // "positionClass": "toast-bottom-center",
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
}

// setInterval(function() {
//   toastr.error('Hello World');
// }, 3000);

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$("#registerForm").submit(function(event) {
	event.preventDefault();

	formData = $(this).serialize();
	url = $(this).attr('action');
	btn = $("#registerFormBtn");

	$.ajax({
		url: url,
		type: 'POST',
		dataType: 'json',
		data: formData,
		beforeSend: function() {
			btn.html('Please Wait...');
			$('.error').html('').hide();
		}, success: function(res) {
			
			if (!res.status) {
				if (res.error == 'field') {
					$('.error').show();
					$.each(res.errors, function(index, val) {
						$(`#registerForm .${index}Err`).html(val);
					});

					toastr.error(res.msg);

				}
			} else {
				$("#registerForm").hide();
				$("#otpForm").show();
				$("#formTitle").html('Verify')
			}

			btn.html('Register');

		}, error: function (xhr, status, error) {            
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
	})

});

$("#loginForm").submit(function(event) {
	event.preventDefault();

	formData = $(this).serialize();
	url = $(this).attr('action');
	btn = $("#loginFormBtn");

	$.ajax({
		url: url,
		type: 'POST',
		dataType: 'json',
		data: formData,
		beforeSend: function() {
			btn.html('Please Wait...');
			$('.error').html('').hide();
		}, success: function(res) {
			
			if (!res.status) {
				if (res.error == 'field') {
					$('.error').show();
					$.each(res.errors, function(index, val) {
						$(`#loginForm .${index}Err`).html(val);
					});

					toastr.error(res.msg);

				} else {
					toastr.error(res.msg);
				}
			} else {
				window.location.href = res.redirect;
			}

			btn.html('Login');

		}, error: function (xhr, status, error) {            
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
	})

});

$("#forgotPasswordForm").submit(function(event) {
	event.preventDefault();

	formData = $(this).serialize();
	url = $(this).attr('action');
	btn = $("#forgotPasswordFormBtn");

	$.ajax({
		url: url,
		type: 'POST',
		dataType: 'json',
		data: formData,
		beforeSend: function() {
			btn.html('Please Wait...');
			$('.error').html('').hide();
		}, success: function(res) {
			
			if (!res.status) {
				if (res.error == 'field') {
					$('.error').show();
					$.each(res.errors, function(index, val) {
						$(`#forgotPasswordForm .${index}Err`).html(val);
					});

					toastr.error(res.msg);

				} else {
					toastr.error(res.msg);
				}
			} else {
				$("#forgotPasswordForm")[0].reset();
				toastr.success(res.msg);
			}

			btn.html('Reset Password');

		}, error: function (xhr, status, error) {            
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
	})

});

$("#resetPasswordForm").submit(function(event) {
	event.preventDefault();

	formData = $(this).serialize();
	url = $(this).attr('action');
	btn = $("#resetPasswordFormBtn");

	$.ajax({
		url: url,
		type: 'POST',
		dataType: 'json',
		data: formData,
		beforeSend: function() {
			btn.html('Please Wait...');
			$('.error').html('').hide();
		}, success: function(res) {
			
			if (!res.status) {
				if (res.error == 'field') {
					$('.error').show();
					$.each(res.errors, function(index, val) {
						$(`#resetPasswordForm .${index}Err`).html(val);
					});

					toastr.error(res.msg);

				} else {
					toastr.error(res.msg);
				}
			} else {
				toastr.success(res.msg);
				setTimeout(function() {
					window.location.href = res.redirect
				}, 3000);
			}

			btn.html('Update Password');

		}, error: function (xhr, status, error) {            
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
	})

});

const inputs = document.querySelectorAll('.otp-input');

inputs.forEach((input, index) => {
	input.addEventListener('input', (e) => {
	  // Only allow numbers
	  e.target.value = e.target.value.replace(/\D/g, '');

	  // Auto-focus next input
	  if (input.value.length === 1 && index < inputs.length - 1) {
	    inputs[index + 1].focus();
	  }
	});

	input.addEventListener('keydown', (e) => {
	  // Backspace goes to previous input
	  if (e.key === 'Backspace' && input.value === '' && index > 0) {
	    inputs[index - 1].focus();
	  }
	});
});

$("#otpForm").submit(function(event) {
	event.preventDefault();

	formData = $(this).serialize();
	url = $(this).attr('action');
	btn = $("#otpFormBtn");

	$.ajax({
		url: url,
		type: 'POST',
		dataType: 'json',
		data: formData,
		beforeSend: function() {
			btn.html('Please Wait...');
			$('.error').html('').hide();
		}, success: function(res) {
			
			if (!res.status) {
				if (res.error == 'field') {
					//$('.error').show();
					$.each(res.errors, function(index, val) {
						$(`#otpForm .${index}Err`).html(val);
					});

					toastr.error('The OTP is required.');

				} else {
					$(".otpErr").html(res.msg).show();

					toastr.success(res.msg);
				}
			} else {
				
				window.location.href = res.redirect;
				
			}

			btn.html('Verify');

		}, error: function (xhr, status, error) {            
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
	})

});

$("#resendOtpBtn").click(function(event) {

	url = $(this).data('action');
	
	$.ajax({
		url: url,
		type: 'POST',
		dataType: 'json',
		beforeSend: function() {
			$("#resendOtpBtn").html('Please Wait...');
			$('.otpErr').html('').hide();
		}, success: function(res) {
			
			if (!res.status) {
				if (res.error == 'field') {
					//$('.error').show();
					$.each(res.errors, function(index, val) {
						$(`#otpForm .${index}Err`).html(val);
					});

					toastr.error('The OTP is required.');

				} else {
					toastr.error(res.msg);
				}
			} else {
				
				$(".otpErr").html(res.msg).show().addClass('green');				
				toastr.success(res.msg);

			}

			if (res.resendCount >= 3) {
				$("#resendOtpBtn").hide();
				toastr.error(res.msg);
			}

			$("#resendOtpBtn").html('Resend OTP');

		}, error: function (xhr, status, error) {            
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
	})

});

$("#account .login").click(function (e) {
	$('#auth-modal').fadeIn().css('display', 'flex');
	$('#flip-card').removeClass('rotate-y-180');
});

$("#account .register").click(function (e) {
	$('#auth-modal').fadeIn().css('display', 'flex');
	$('#flip-card').addClass('rotate-y-180');
});

const handleListingType = (el) => {
	var listingType = $(el).val();
	var url = $(el).data('action');

	$("#listingType").val(listingType);

	$.ajax({
		url: url,
		type: 'POST',
		dataType: 'json',
		data: {listingType: listingType},
		beforeSend: function() {
			$("#propertyCategory").html(`<option value="">Select Property Category</option>`);
			$("#propertyType").html(`<option value="">Select Property Type</option>`);
		}, success: function(res) {
			
			if (!res.status) {
				if (res.error == 'field') {
					//$('.error').show();
					$.each(res.errors, function(index, val) {
						$(`#otpForm .${index}Err`).html(val);
					});

				} else {
					toastr.error(res.msg);
				}
			} else {
				
				$("#propertyCategory").html(res.options);
				$("#propertyType").html(`<option value="">Select Property Type</option>`);

			}

		}, error: function (xhr, status, error) {            
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
	})
}

const handlePropertyCategory = (el) => {

	var url = $(el).data('action');

	var listingType = $("#listingType").val();
	var propertyCategory = $(el).val();
	
	if ($(el).find(':selected').text().toLowerCase() == 'land') {
		$(".land").hide();
	} else {
		$(".land").show();
	}

	$.ajax({
		url: url,
		type: 'POST',
		dataType: 'json',
		data: {listingType: listingType, propertyCategory: propertyCategory},
		beforeSend: function() {
			$("#propertyType").html(`<option value="">Select Property Type</option>`);
		}, success: function(res) {
			
			if (!res.status) {
				if (res.error == 'field') {
					//$('.error').show();
					$.each(res.errors, function(index, val) {
						$(`#otpForm .${index}Err`).html(val);
					});

				} else {
					toastr.error(res.msg);
				}
			} else {
				
				$("#propertyType").html(res.options);

			}

		}, error: function (xhr, status, error) {            
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
	})
}

const getNeighbourhood = (el) => {
	var url = $(el).data('action');
	var city = $(el).val();

	$.ajax({
		url: url,
		type: 'POST',
		dataType: 'json',
		data: {city: city},
		beforeSend: function() {
			$('#neighbourhood').empty().trigger('change');
		}, success: function(res) {
			
			if (!res.status) {
				if (res.error == 'field') {
					//$('.error').show();
					$.each(res.errors, function(index, val) {
						//$(`#otpForm .${index}Err`).html(val);
					});

				} else {
					toastr.error(res.msg);
				}
			} else {
				
				$('#neighbourhood').html(res.options).trigger('change');

			}

		}, error: function (xhr, status, error) {            
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
	})
}

$("#propertyForm").submit(function(event) {
	event.preventDefault();

	initCkeditor();

	var url = $(this).attr('action');
	var formData = new FormData(this);

	$.ajax({
		url: url,
		type: 'POST',
		dataType: 'json',
		data: formData,
		cache: false,
	    contentType: false,
	    processData: false,
		beforeSend: function() {
			$("#propertyFormBtn").html('Please Wait...');
		}, success: function(res) {
			
			if (!res.status) {
				if (res.error == 'field') {
					//$('.error').show();
					$.each(res.errors, function(index, val) {
						$(`#propertyForm #${index}Err`).html(val);
					});

					toastr.error(res.msg);

				} else {
					toastr.error(res.msg);
				}
			} else {
				
				toastr.success(res.msg);

				setTimeout(function() {
					location.reload();
				}, 2000);
			}

			$("#propertyFormBtn").html('Submit');

		}, error: function (xhr, status, error) {            
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
	})

});

$("#propertyEnquiryForm").submit(function(event) {
	event.preventDefault();

	formData = $(this).serialize();
	url = $(this).attr('action');
	
	$.ajax({
		url: url,
		type: 'POST',
		dataType: 'json',
		data: formData,
		beforeSend: function() {
			$("#propertyEnquiryFormBtn").html('Please Wait...');
			$('.error').html('')
		}, success: function(res) {
			
			if (!res.status) {
				if (res.error == 'field') {
					//$('.error').show();
					$.each(res.errors, function(index, val) {
						$(`#propertyEnquiryForm .${index}Err`).html(val);
					});

					toastr.error(res.msg);
				} else {
					toastr.error(res.msg);
				}
			} else {
				toastr.success(res.msg);
				$('.close-popup').trigger('click');
			}

			$("#propertyEnquiryFormBtn").html('Inquire Now');

		}, error: function (xhr, status, error) {            
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
	})
});

$("#contactForm").submit(function(event) {
	event.preventDefault();

	formData = $(this).serialize();
	url = $(this).attr('action');
	
	$.ajax({
		url: url,
		type: 'POST',
		dataType: 'json',
		data: formData,
		beforeSend: function() {
			$("#contactFormBtn").html(`<span class="absolute inset-0 bg-white text-[#000]"></span>
	              <span class="absolute inset-0 flex justify-center items-center font-bold text-[#fff] whiteTexts"> 
	                Please Wait...
	              </span>
	          Please Wait...`);
			$("#contactFormBtn .whiteTexts").html('Please Wait...');
			$('.error').html('')
		}, success: function(res) {
			
			if (!res.status) {
				if (res.error == 'field') {
					//$('.error').show();
					$.each(res.errors, function(index, val) {
						$(`#contactForm .${index}Err`).html(val);
					});

					toastr.error(res.msg);
				} else {
					toastr.error(res.msg);
				}
			} else {
				toastr.success(res.msg);
				$("#contactForm")[0].reset();
			}

			$("#contactFormBtn").html(`<span class="absolute inset-0 bg-white text-[#000]"></span>
	              <span class="absolute inset-0 flex justify-center items-center font-bold text-[#fff] whiteTexts"> 
	                Submit
	              </span>
	          Submit`);

		}, error: function (xhr, status, error) {            
            var errorMessage = xhr.responseJSON;
            toastr.error(errorMessage.message);
        }
	})
});