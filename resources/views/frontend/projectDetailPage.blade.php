@extends('vwFrontMaster')

@section('content')

<!-- <link rel="stylesheet" href="{{ asset('public/frontend/project/') }}/css/bootstrap.min.css"> -->
<link rel="stylesheet" href="{{ asset('public/frontend/project/') }}/css/slick.css">
<link rel="stylesheet" href="{{ asset('public/frontend/project/') }}/font/Gotham/stylesheet.css">
<link rel="stylesheet" href="{{ asset('public/frontend/project/') }}/font/montserrat/stylesheet.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="{{ asset('public/frontend/project/') }}/css/style.css">
<link rel="stylesheet" href="{{ asset('public/frontend/project/') }}/css/responsive.css">
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css">
<style type="text/css">
    @font-face {
        font-family: 'cobbler-black';
        src: url('{{ asset('public/frontend/project/') }}/font/cobbler/cobbler-black.otf') format('opentype');
    }
    @font-face {
       font-family: 'cobbler-bold';
       src: url('{{ asset('public/frontend/project/') }}/ofnt/cobbler/cobbler-bold.otf') format('opentype');
    }
    @font-face {
       font-family: 'cobbler-light';
       src: url('{{ asset('public/frontend/project/') }}/font/cobbler/cobbler-light.otf') format('opentype');
    }
    @font-face {
       font-family: 'cobbler-medium';
       src: url('{{ asset('public/frontend/project/') }}/font/cobbler/cobbler-medium.otf') format('opentype');
    }
    @font-face {
       font-family: 'cobbler-regular';
       src: url('{{ asset('public/frontend/project/') }}/font/cobbler/cobbler-regular.otf') format('opentype');
    }
    @font-face {
       font-family: 'cobbler-semi-bold';
       src: url('{{ asset('public/frontend/project/') }}/font/cobbler/cobbler-semi-bold.otf') format('opentype');
    }
  
    .highlights .content .highlights-card .dubai-icons span{
        width: 125px;
        margin: auto;
    }
    header a{
        color: #000;
    }
    header .container{
        left: 50%;
        transform: translate(-50%);
    }
    footer{
        padding: 5%;
    }
    .footer-social-block{
        margin: 8% 0;
    }
    .footerBottom ul{
        margin: 3% 0 0;

    }
    footer .links{
        width: 23%;
    }
    #opportunity .opportunity-sec{
        align-items: center;
    }
    .opportunity .content h2{
        font-size: 32px;
    }
</style>

<style>
        .main-nav_{
            display: grid;
            grid-template-columns: 1fr auto 1fr;
       }
       .main-nav_ li:first-child{
            text-align:right;
       }
      
    </style>

<style>
    @media(max-width: 768px){
        .icon-body{
            display: block!important;
        }
        .highlights .content ._flex{
            display: block;
        }
        .highlights .content .highlights-card .dubai-icons{
            width: 100%!important;
            text-align: center;
        }
        .mobile-logo-slider .slick-dots{
            display:flex;
            gap:10px;
            justify-content:center;
            list-style:none;
            align-items:center;
            margin:20px 0 0;
        }
        .mobile-logo-slider .slick-dots li button{
            background:#d6437a;
            width:12px;
            height:12px;
            border-radius:100%;
            color:transparent;
            border:1px solid #d6437a;
            color:transparent;
        }
        .mobile-logo-slider .slick-dots li.slick-active button{
            background:#000;
            border:1px solid #000;
        }
        .mobile-logo-slider .slick-arrow{
            border:none;
            position:absolute;
        }
        .mobile-logo-slider .slick-prev{
            top:40%;
            left:6%;
        }
        .mobile-logo-slider .slick-next{
            right:6%;
            top:40%;
        }
        
    }
</style>
@if($gallerySection->status)
<div class="home_banner">
    <div class="main banner-slider">
        <?php foreach($gallerySection->images as $galleryImg): ?>
            <img src="<?php echo getImg($galleryImg); ?>" alt="" class="banner_img">
        <?php endforeach ?>
    </div>
</div>
@endif

<section class="root_">
    @if($aboutSection->status)
    <div class="opportunity" id="opportunity">
        <div class="main">
            <div class="container_">
                <div class="content">
                    <div class="opportunity-sec">
                        <div class="opportunity-left">
                            
                            <h2>{{ $aboutSection->heading }}</h2>

                            {!! $aboutSection->description !!}

                            <div class="opportunity-left-btns">
                                @if($aboutSection->brochure):
                                <a download href="<?php echo getImg($aboutSection->brochure); ?>" class="main-btn">Download Brochure</a>
                                @endif  

                                @if($aboutSection->floorPlan):
                                <a download href="<?php echo getImg($aboutSection->floorPlan); ?>" class="main-btn">Download Floor Plan</a>
                                @endif
                            </div>
                        </div>
                        <div class="opporunity-right">
                            <img src="{{ getImg($aboutSection->image) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($amenitySection->status)
    <div class="highlights highlites-icons-sec" id="highlights">
        <div class="main">
            <div class="container_">
                <div class="content">                   
                    <div class="_flex">
                        <div>
                            <div class="heads">
                                <div class="details">
                                    <h4>{{ $amenitySection->heading }}</h4>
                                    <p>{{ $amenitySection->description }}</p>
                                </div>
                            </div>
                            <div class="salient-features highlights-card open__s">
                                <div class="icon-body europe-icons mobile-logo-slider">
                                    @foreach($amenityList as $amenityL)
                                    <div class="dubai-icons">
                                        <img src="{{ getImg($amenityL->image) }}">   
                                        <span>{{ $amenityL->title }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if($locationSection->status)
    <div class="location" id="location">
        <div class="main">
            <div class="container_">
                <div class="content">
                    <h2>{{ $locationSection->heading }}</h2>
                    <div class="detail">
                        
                        <!-- <img src=""> -->

                        @if($locationSection->map)
                        <div style="display:inline-block; overflow:hidden;width:100%;" class="detail-iframe">
                            {!! $locationSection->map !!}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    
    @if($videoSection->status)
    <div class="video" id="video">
        <div class="main">
            <div class="container_">
                <div class="content">
                    <h2>{{ $videoSection->heading }}</h2>
                    {!! $videoSection->description !!}
                   <div class="video-main" style="margin-top: 30px;">
                        <!-- <video autoplay muted loop>
                            <source src="" type="video/mp4">
                        </video> -->
                        <!-- <iframe src="{{ $videoSection->video }}"></iframe> -->
                         <iframe 
                            width="100%" 
                            height="100%" 
                            src="{{ $videoSection->video }}" 
                            frameborder="0" 
                            allow="autoplay; encrypted-media" 
                            allowfullscreen>
                        </iframe>
                    </div> 
                </div>
            </div>
        </div>
    </div>
    @endif

    <style type="text/css">

    
   /* select {
        max-height:50px;
    }
*/    .intl-tel-input { width: 100%; } 
      .erfname, .erlname, .eremail { color: red; }
      
      
    .back-to-top {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background-color: #a48748;
        color: white;
        width: 50px;
        height: 50px;
        border:1px solid #a48748;
        border-radius: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        font-size:27px;
        }
        .back-to-top:hover {
        background-color: #d6437a;
        border:1px solid #d6437a;
        color:#fff;
        }
        .back-to-top.show {
        opacity: 1;
        visibility: visible;
        }
    </style>

    <div class="enquire_form d_block" id="contact-us">
            <div class="main">
                <div class="container_">
                    <h2>Register Your Interest</h2>
                    <div class="enquire-sec-inner">
                        <div class="enquire-form-img">
                            <img src="{{ asset('public/frontend/project/') }}/img/enquire-form-left.png">
                        </div>
                        <div class="content">
                            <form id="contactForm">
                                <div class="form-grid">
                                    <select>
                                        <option>Mr</option>
                                        <option>Mrs</option>
                                        <option>Ms</option>
                                    </select>
                                    <div>
                                    <input type="text" name="fname" placeholder="First Name*">
                                    <dd class="erfname"></dd>
                                    </div>
                                    <div>
                                    <input type="text" name="lname" placeholder="Last Name*">
                                    <dd class="erlname"></dd>
                                    </div>
                                    <div>
                                    <input type="text" name="email" placeholder="Your Email*">
                                    <dd class="eremail"></dd>
                                    </div>
                                </div>
                   <input type="tel" id="phone" class="form-control mobile_code" placeholder="Phone Number" name="phone">
                   <dd class="erphone"></dd>
                                <select name="subject">
                                    <option>—Please choose an option—</option>
                                    <option>Broker</option>
                                    <option>Investor</option>
                                    <option>Other</option>
                                </select>
                                <input type="hidden" name="action" value="contact">
                                <div class="_flex">
                                    <p>
                                        <div class="check-label">
                                            <input checked type="checkbox" class="i-agree"> 
                                            <span>I'd like to hear about news and offers.</span>
                                        </div>
                                         <span> By submitting this form you are agreeing to the <a href="#">Terms & Conditions</a></span></p>
                                         <p class="form-message"></p>
                                    <button>Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <div class="copyriht_text">
        <div class="main">
            <div class="container_">
                <div class="content">
                    <p>Copyright © <?php echo date('Y') ?>. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <a href="#" class="back-to-top">↑</a>

    </section>
    <script src="{{ asset('public/frontend/project/') }}/js/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput-jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>
    <script src="{{ asset('public/frontend/project/') }}/js/script.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>
    <script src="{{ asset('public/frontend/project/') }}/js/bootstrap.min.js"></script>
    <script src="{{ asset('public/frontend/project/') }}/js/slick.js"></script>
    <script type="text/javascript">

      

        // back to top scroll btn js
         $(document).ready(function() {
                
                // mobile logo slide start
                function initSlick() {
                const $slider = $('.mobile-logo-slider');
                const windowWidth = $(window).width();
            
                if (windowWidth <= 767) {
                  if (!$slider.hasClass('slick-initialized')) {
                    $slider.slick({
                      slidesToShow: 1,
                      slidesToScroll: 1,
                      arrows: true,
                      dots: true,
                      infinite: false,
                      autoplay: true,
                      prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-chevron-left"></i></button>',
                      nextArrow: '<button type="button" class="slick-next"><i class="fas fa-chevron-right"></i></button>',
                      autoplaySpeed: 3000
                    });
                  }
                } else {
                  if ($slider.hasClass('slick-initialized')) {
                    $slider.slick('unslick');
                  }
                }
              }
            
              initSlick();
            
              $(window).on('resize', function() {
                initSlick();
              });
                 
             // mobile logo slide end
             
             
                // Show/hide back-to-top button
                $(window).scroll(function() {
                    if ($(this).scrollTop() > 300) {
                        $('.back-to-top').addClass('show');
                    } else {
                        $('.back-to-top').removeClass('show');
                    }
                });

            // Smooth scroll to top
            $('.back-to-top').click(function(e) {
                e.preventDefault();
                $('html, body').animate({scrollTop: 0}, 500);
            });
        });
            
        // banner slider
        $(".banner-slider").slick({
            arrows:true,
            slidesToShow: 3,
            slidesToScroll: 1,
            infinite: true,
            prevArrow: '<i class="fa-solid fa-chevron-left" class="slick-prev"></i>',
            nextArrow: '<i class="fa-solid fa-chevron-right" class="slick-next"></i>',
            speed:1200,
            cssEase: 'cubic-bezier(0.645, 0.045, 0.355, 1)', 
              useTransform: true,    
              adaptiveHeight: false,  
              waitForAnimate: true,
            autoplay:true,
            // autoplaySpeed:2000
            responsive: [
              {
                breakpoint: 768,
                settings: {
                  slidesToShow: 2,
                  centerPadding: '10px'
                }
              },
              {
                breakpoint: 480,
                settings: {
                  slidesToShow: 1
                 
                }
              }
            ]
        });
    </script>
    <script>
      $(document).ready(function() {
        // Initialize phone input
        const phoneInput = $("#phone").intlTelInput({
          initialCountry: "ae",
          separateDialCode: true,
        });

        // Form submission
        $("#contactForm").submit(function(e) {
          e.preventDefault();
          $("form dd").html(""); // Clear previous errors

          // Validate phone number
        const rawNumber = phoneInput.intlTelInput("getNumber"); // e.g., "+971501234567"
        const countryData = phoneInput.intlTelInput("getSelectedCountryData");
        const countryCode = countryData.dialCode; // e.g., "971"

        // Add hyphen ONLY after country code (e.g., "+971-501234567")
        let formattedNumber = "";
        if (rawNumber) {
          formattedNumber = `+${countryCode}-${rawNumber.replace(`+${countryCode}`, "")}`;
        }
        
          const fd = $(this).serialize() + "&full_phone=" + encodeURIComponent(formattedNumber);

          // AJAX submission
          $.ajax({
            url: '',
            type: 'POST',
            data: fd,
            success: function(res) {
              try {
                const data = JSON.parse(res);
                if (data.error) {
                  if (data.type === 'field') {
                    for (const e in data.errors) {
                      $('.er' + e).html(data.errors[e]).css("color", "red");
                    }
                  } else {
                    $(".form-message").html(data.msg).css("color", "red");
                  }
                } else {
                  $(".form-message").html(data.msg).css("color", "green");
                  $("#contactForm")[0].reset();
                  phoneInput.intlTelInput("setNumber", ""); // Reset phone input
                }
              } catch (e) {
                console.error("AJAX Error:", e);
              }
            },
            error: function(xhr, status, error) {
              $(".form-message").html("An error occurred. Please try again.").css("color", "red");
            }
          });
        });
      });
    </script>

@endsection