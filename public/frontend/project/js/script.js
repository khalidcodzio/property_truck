

$(function() {
	$('.hamburger-menu').click(function(){
		// $('.bar-top').css('rotate','45deg');
		// $('.bar-middle').css({
		// 	'translateX':'1rem',
		// 	'opacity':'0'
		// });
		// $('.bar-bottom').css('rotate','-45deg');
		$(this).toggleClass('open');
		$('header .main-nav_').toggleClass('mob-nav');
	});
	if (window.matchMedia('(max-width: 1200px)').matches) {
        $(".drop-click").click(function(){
			// alert("hii faizan");
			$(".dropdowns").slideToggle();
		});
    } else {
        //...
    }
    
	$('.image-popup-vertical-fit').magnificPopup({
		type: 'image',
		callbacks: {
		beforeOpen: function() {
			$('body').addClass('mfp-active');
			$('.magnific-img.close__').css('display','block');
		},
		beforeClose: function() {
			$('body').removeClass('mfp-active');
			$('.magnific-img.close__').hide();
		}
	},
	  	mainClass: 'mfp-with-zoom', 
		  	gallery:{
					enabled:true
				},

		  	zoom: {
			    enabled: true, 

			    duration: 300, // duration of the effect, in milliseconds
			    easing: 'ease-in-out', // CSS transition easing function

			    opener: function(openerElement) {

			      return openerElement.is('img') ? openerElement : openerElement.find('img');
			  }
			}

	});

	$('.open-popup').magnificPopup({
	    items: [
	      {
	        src: 'img/gallery-img-1.png',
	        title: 'gallery-img-1.png'
	      },
	      {
	        src: 'img/gallery-img-2.png',
	        title: 'gallery-img-2.png'
	      },
	      {
	        src: 'img/gallery-img-3.png',
	        title: 'gallery-img-3.png'
	      },
	      {
	        src: 'img/gallery-img-4.png',
	        title: 'gallery-img-4.png'
	      },
	      {
	        src: 'img/gallery-img-5.jpg',
	        title: 'gallery-img-5.jpg'
	      },
	      {
	        src: 'img/gallery-img-6.jpg',
	        title: 'gallery-img-6.jpg'
	      },
	      {
	        src: 'img/gallery-img-7.jpg',
	        title: 'gallery-img-7.jpg'
	      },
	      {
	        src: 'img/gallery-img-8.jpg',
	        title: 'gallery-img-8.jpg'
	      },
	      {
	        src: 'img/gallery-img-9.jpg',
	        title: 'gallery-img-9.jpg'
	      },
	      {
	        src: 'img/gallery-img-10.jpg',
	        title: 'gallery-img-10.jpg'
	      },
	      {
	        src: 'img/gallery-img-11.jpg',
	        title: 'gallery-img-11.jpg'
	      },
	      {
	        src: 'img/gallery-img-12.jpg',
	        title: 'gallery-img-12.jpg'
	      },
	      {
	        src: 'img/gallery-img-13.jpg',
	        title: 'gallery-img-13.jpg'
	      },
	      {
	        src: 'img/gallery-img-14.jpg',
	        title: 'gallery-img-14.jpg'
	      },
	      {
	        src: 'img/gallery-img-15.jpg',
	        title: 'gallery-img-15.jpg'
	      }
	      
	    ],
	    gallery: {
	      enabled: true
	    },
	    type: 'image' // this is a default type
	});


	$('.video .play-btn, .video .video-thumb').click(function(){
		$(this).parent().children().show().trigger('play');
		$(this).parent().children('.play-btn').toggle();
	});
	$('.video video').click(function(){
		$('.video .play-btn').toggle();
	});
	// handle links with @href started with '#' only
	$(document).on('click', 'a[href^="#"]', function(e) {
	    // target element id
	    var id = $(this).attr('href');

	    // target element
	    var $id = $(id);
	    if ($id.length === 0) {
	        return;
	    }

	    // prevent standard hash navigation (avoid blinking in IE)
	    e.preventDefault();

	    // top position relative to the document
	    var pos = $id.offset().top - 20;

	    // animated top scrolling
	    $('body, html').animate({scrollTop: pos});
	    $('.hamburger-menu').removeClass('open');
		$('header .main-nav_').removeClass('mob-nav');
	});

	// $('.highlights-card .head').click(function(){
	// 	$(this).parent().toggleClass('open__');
	// 	var thisEl = $(this).next()[0];
	// 	$(thisEl).slideToggle();
	// 	$(this).toggleClass('open_rotate');
	// 	console.log(thisEl)
	// });
	
	// $('.enquire_about i, .enquire_about h3').click(function(){
	// 	$('.enquire_form').slideToggle();
	// 	$('.enquire_about i').toggleClass('open_rotate');
	// });
	
	$('.enquire_about').click(function(){
		var enquiryFormsec = $(this).parent("body").children('.root_').children(".enquire_form");
		// console.log(enquiryFormsec);
		$(enquiryFormsec).slideToggle();
		$('.enquire_about i').toggleClass('open_rotate');
	});

	// phone number

	

	// $('.video .content').slick({
	// 	slidesToShow: 1,
	// 	slidesToScroll: 1,
	// 	autoplay: true,
	// 	autoplaySpeed: 3000,
	// 	infinite: false,
	// 	arrows: false,
	// 	dots: true
	// });
});