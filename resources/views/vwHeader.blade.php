<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ setting('website_name') }} | {{ $title ?? null }}</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Tailwind via browser CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Google Fonts (Lora) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

    <!-- Slick Carousel CSS -->
    <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A==" crossorigin="anonymous" referrerpolicy="no-referrer" />-->
    <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css" integrity="sha512-XOe+ot9XElY0O7hI1MzEYK/PprpKxA1+I0NRIh8T+Lp9+kYZpKY9DoKHb6zxrK9JgqVK4U65+XDXYvrcExTOXA==" crossorigin="anonymous" referrerpolicy="no-referrer" />-->
    
       <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
       <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
       <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    <!-- AOS Animation CSS -->
    <!--<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">-->
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!--custom css-->
      <link href="{{ asset('public/frontend/img/') }}/style.css">
      
      <!--latest fontawesome-->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />

      @if(isset($editor) && $editor)
        @include('user.ckeditor')
      @endif
      
       <style>

        .error {
          color: red;
        }


       .stickyleftLogo{
           display:none;
       }
       .headerBg .stickyleftLogo{
           display:block;
           margin:unset;
       } 
       .headerBg .dropdown a{
           font-weight:400;
       }
       .headerBg .logocenterMain{
           display:none;
       } 
        html, body{
            font-family: 'plusjakartasans', sans-serif;
            overflow-x:hidden;
        }
        @font-face {
          font-family: 'cobbler-bold';
          src: url('{{ asset('public/frontend/img/') }}/cobbler-bold.otf') format('opentype');
        }
        
        @font-face {
          font-family: 'cobbler-regular';
          src: url('{{ asset('public/frontend/img/') }}/cobbler-regular.otf') format('opentype');
        }
         @font-face {
          font-family: 'plusjakartasans';
          src: url('{{ asset('public/frontend/img/') }}/plusjakartasans.ttf') format('truetype');
        }
        
        .headerBg{
            /*background-image: linear-gradient(to right, #0b0e13, #082449);*/
            margin: 20px auto;
            width: 93%;
            left: 50%;
            transform: translate(-50%);
            border-radius: 16px;
         }
         .slick-dots li.slick-active button:before{
         opacity:0!important;
         }
         .slick-dots li button:before{
         opacity:0!important;
         }
         .lora-font{
         font-family: "Lora", serif;
         font-optical-sizing: auto; 
         font-weight: 600;
         font-style: normal;
         }
         html,
         body{
         font-optical-sizing: auto;
         font-style: normal;
         }
         .logoSlider .slick-slide {
         width: 300px !important;
         }
         .logoSlider .slick-track {
         display: flex !important;
         align-items: center;
         }
         .projectSlider .project{
         position: relative;
         z-index: 2;
         }
         .projectSlider .project:before{
         position: absolute;
         content: "";
         width: 100%;
         height: 100%;
         top: -83px;
         left: -40px;
         background: white;
         transform: rotate(20deg) scale(1.8);
         z-index: -1;
         }
         .projectSlider .slick-track {
         display: flex !important;
         align-items: center;
         }
         .projectSlider .slick-list{
         overflow: hidden;
         padding-bottom: 24px;
         }
         .projectSlider .slide{
         display: flex!important;
         }
         .projectSlider{
         position: relative;
         }
         .projectSlider .slick-dots{
         display: flex;
         justify-content: center;
         padding-top: 16px;
         gap: 10px;
         }
         .projectSlider .slick-dots li button{
         background: #fff;
         width: 12px;
         height: 12px;
         border-radius: 50%;
         }
         .projectSlider .slick-dots li.slick-active button{
         background: #00da9f;
         }
         .projectSlider .slick-prev{
         left: -55px;
         }
         .projectSlider .slick-prev:before,
         .projectSlider .slick-next:before{
         font-size: 32px;
         color: #fff;
         }
         .projectSlider .slick-next{
         right: -40px;
         }
         .exploreSlider .slick-track{
         display: flex!important;
         align-items: center;
         gap: 32px;
         }
         .exploreSlider .slick-list{
         overflow: hidden;
         padding-bottom: 24px;
         }
         .exploreSlider{
         position: relative;
         }
         .exploreSlider .slick-dots{
         display: flex;
         justify-content: center;
         padding-top: 16px;
         gap: 10px;
         }
         .exploreSlider .slick-dots li button{
         background: #fff;
         width: 12px;
         height: 12px;
         border-radius: 50%;
         }
         .exploreSlider .slick-dots li.slick-active button{
         background: #00da9f;
         }
         .slick-slider {
         overflow: visible !important; /* test purpose */
         }
         
         
         /*start media*/
         @media(max-width: 768px){
         .hamburger svg{
            stroke:#fff!important;
        }
        .headerBg .hamburger svg{
            stroke:#000!important;
        }
         .headerBg .stickyleftLogo{
             width:50%;
         }
             
         .projectSlider .slide{
         flex-direction: column;
         }
         .findATruckA{
            display:none;
         }
         .Whatsapp{
            display:none;
         }
         .mobileLeftA{
             display:none;
         }
        .logocenterMain{
            margin:unset;
            width:19%!important;
        }
         
         
         }
         
         /*sticky header css*/
       .headerBg .logocenterMain{
           margin:unset;
       }
       .headerBg .headerRelative{
           justify-content: space-between;
            padding: 17px 28px;
            border-radius: 14px;
            margin-bottom: 12px;
            -webkit-backdrop-filter: blur(5px);
            background: rgba(255, 255, 255, 80%);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(1px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
       }
        .headerBg .leftNavigationMain .relative.group{
            display:none;
        }
        .headerBg .rightNavigationMain .relative.group{
            display:none;
        }
        .headerBg .rightNavigationMain a{
            display:none;
        }
        .hamburger svg{
            stroke:#000;
            cursor:pointer;
        }
        
        .headerPause {
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        
        .headerPause.show {
            opacity: 1;
            visibility: visible;
        }
        .dropdown{
            -webkit-backdrop-filter: blur(5px);
            background: rgba(255, 255, 255, 80%);
            border-radius: 16px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(1px);
            -webkit-backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .subMenuIconRotate i{
            transition:all .2s linear;
        }
        .find-a-property-dropdown a:hover i{
            color:#fff;
        }
        .subMenuIconRotate:hover i{
            transform:rotate(-90deg);
        }    
      
        /* Hide number input arrows for Chrome, Safari, Edge, Opera */
        .no-arrow::-webkit-inner-spin-button,
        .no-arrow::-webkit-outer-spin-button {
          -webkit-appearance: none;
          margin: 0;
        }

        /* For Firefox */
        .no-arrow {
          -moz-appearance: textfield;
        }
  </style>
    <!-- Tailwind Custom Styles -->
    <style>
      .perspective {
        perspective: 1000px;
      }
      #flip-card {
        width: 100%;
        min-height: 455px;
        transform-style: preserve-3d;
      }
      .backface-hidden {
        backface-visibility: hidden;
        transform-style: preserve-3d;
      }
      .rotate-y-180 {
        transform: rotateY(180deg);
      }
      #flip-card > div {
        transition: transform 0.6s;
      }
      
    </style>
    
    <!-- JS for Modal Control -->
    <script>
      function openModal() {
        document.getElementById('auth-modal').style.display = 'flex';
      }
      
      function closeModal() {
        document.getElementById('auth-modal').style.display = 'none';
      }
    
      function closeOnBackdrop(event) {
        if (event.target.id === 'auth-modal') {
          closeModal();
        }
      }
    </script>

    {!! setting('header_scripts') !!}
    
</head>
<body>

  {!! setting('body_scripts') !!}
    
<!-- Modal Backdrop -->
<div id="auth-modal" onclick="closeOnBackdrop(event)" class="fixed popupMain inset-0 bg-black bg-opacity-60 flex items-center justify-center z-[999999] hidden">
  <!-- Container with Flip -->
  <div class="relative w-[90%] max-w-md perspective" onclick="event.stopPropagation()">
    <!-- Close Button -->
    <button onclick="closeModal()" class="absolute -top-4 -right-4 bg-white dark:bg-gray-800 text-black dark:text-white py-2 px-3 rounded-full shadow-lg hover:bg-gray-100 dark:hover:bg-gray-700 z-10 cursor-pointer">
      ✕
    </button>

    <div id="flip-card" class="transition-transform duration-500 transform-style-preserve-3d relative w-full h-full rotate-y-180">
      
      <!-- Front Side (Login) -->
      <div class="absolute inset-0 bg-white dark:bg-gray-900 rounded-xl p-6 shadow-lg backface-hidden">
        <h2 class="text-xl font-semibold text-center text-gray-800 dark:text-white mb-6">Login</h2>
        <form action="{{ route('userLogin'); }}" id="loginForm" class="space-y-4">
          
          <input name="email" type="email" placeholder="Email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white" />
          <span class="emailErr error text-white text-sm"></span>

          <input name="password" type="password" placeholder="Password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white" />
          <span class="passwordErr error text-white text-sm"></span>
          
          <button id="loginFormBtn" class="w-full bg-[#02295a] text-white py-2 rounded-lg hover:bg-[#02295ad1] transition cursor-pointer">Login</button>
        </form>
        <div class="text-center mt-4">
          <p class="text-sm text-gray-600 dark:text-gray-300">Or login with</p>
          <button class="mt-2 inline-flex items-center gap-2 px-4 py-2 border rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 dark:text-white cursor-pointer">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5" />
            Google
          </button>
        </div>
        <p class="mt-6 text-center text-sm text-gray-600 dark:text-gray-300">
          Don’t have an account? 
          <button onclick="document.getElementById('flip-card').classList.toggle('rotate-y-180')" class="text-[#02295a] hover:underline dark:text-blue-400 cursor-pointer">Register</button>

          <p class="text-sm text-gray-600 dark:text-gray-300 text-center my-2">Or</p>

          <a href="{{ route('userForgotPassword') }}" class="text-[#02295a] text-[14px] block text-center hover:underline dark:text-blue-400 cursor-pointer">Forgot Password</a>

        </p>
      </div>

      <!-- Back Side (Register) -->
      <div class="absolute inset-0 bg-white dark:bg-gray-900 rounded-xl p-6 shadow-lg rotate-y-180 backface-hidden">
        <h2 id="formTitle" class="text-xl font-semibold text-center text-gray-800 dark:text-white mb-6">Register</h2>
        
        <form action="{{ route('userRegister'); }}" id="registerForm" class="space-y-4 flex flex-wrap gap-y-4">
         <div class="w-full mb-2">
            <input name="name" type="text" placeholder="Name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white" value="" />
            <span class="nameErr error"></span>
         </div>

        <div class="grid grid-cols-[1fr_1fr] gap-x-5 gap-y-0">
           <div class="w-full">
            <input name="email" type="email" placeholder="Email" class="w-full mr-[4%] px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white" value="" />
            <span class="emailErr error"></span>0
         </div>

          <div class="w-full">
            <input name="phone" type="tel" placeholder="Phone" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white" val0e="" />
            <span class="phoneErr error"></span>
          </div>

          <div class="w-full">
            <input name="password" type="password" placeholder="Password" class="w-full mr-[4%] px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white" value="" />
            <span class="passwordErr error"></span>
          </div>

          <div class="w-full">
            <input name="confirmPassword" type="password" placeholder="Confirm Password" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white" value="" />
            <span class="confirmPasswordErr error"></span>
          </div>
        </div>

          <div class="w-full"> 
            <input type="hidden" id="userType" class="w-full" name="userType" value="owner">
            <button id="registerFormBtn" type="submit" class="w-full bg-[#02295a] text-white py-2 rounded-lg hover:bg-[#02295ad1] transition">Register</button>
          </div>
        </form>

        <form action="{{ route('userValidateOtp') }}" id="otpForm" class="space-y-4 flex flex-wrap gap-y-4 hidden">
          <div class="w-full px-4 py-2 flex justify-between gap-2" id="otpInputs">
            @for ($i = 0; $i < 6; $i++)
              <input
                type="number"
                name="otp[]"
                min="0"
                max="9"
                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 1)"
                class="w-12 h-12 text-center border rounded-md text-xl focus:outline-none focus:ring focus:border-blue-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white otp-input no-arrow"
              />
            @endfor
          </div>

          <span class="otpErr error w-full block mt-1 text-sm text-red-500"></span>

          <!-- Resend OTP link aligned top-right -->
          <div class="w-full flex justify-end -mt-2">
            <a href="#" data-action="{{ route('userResendOtp') }}" id="resendOtpBtn" class="text-sm text-blue-600 hover:underline">Resend OTP</a>
          </div>

          <!-- Submit button full width -->
          <button id="otpFormBtn" type="submit" class="w-full bg-[#02295a] text-white py-2 rounded-lg hover:bg-[#02295ad1] transition">
            Submit
          </button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-600 dark:text-gray-300">
          Already have an account? 
          <button onclick="document.getElementById('flip-card').classList.toggle('rotate-y-180')" class="text-[#02295a] hover:underline dark:text-blue-400 cursor-pointer">Login</button>
        </p>
        <p class="text-sm text-gray-600 dark:text-gray-300 text-center my-2">Or</p>

          <a href="{{ route('userForgotPassword') }}" class="text-[#02295a] text-[14px] block text-center hover:underline dark:text-blue-400 cursor-pointer">Forgot Password</a>
      </div>

    </div>
  </div>
</div>

<header 
    x-data="{ mobileMenuOpen: false, isScrolled: false }"
    x-init="window.addEventListener('scroll', () => { isScrolled = window.scrollY > 10; if (!isScrolled) mobileMenuOpen = false; })"
    :class="{ 'headerBg': isScrolled }"
    class="fixed headerPause top-0 z-[99999] w-full px-[3%] transition-colors duration-300"
  >
    <div class="container w-full flex items-center justify-between py-6 md:justify-center relative headerRelative" style="left: 50%; transform: translate(-50%);">
        
        <!-- Left Navigation (Desktop) -->
        <nav class="leftNavigationMain hidden md:flex items-center gap-6 font-bold text-white text-sm md:text-md 2xl:text-xl absolute left-0" :class="{ 'hidden': isScrolled }">
          <div class="relative group mobileLeftA">
            <a href="#" class="inline-flex items-center py-1 hover:text-gray-300 text-[18px]" target="_blank">
              Find Property
              <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width: 25px; height: 25px; margin-left: 14px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </a>
            <div class="absolute left-0 top-full bg-white text-black rounded shadow-lg z-10 min-w-[200px] hidden group-hover:block" :class="{ 'hidden': !isScrolled }">
              <!-- Submenu item with hover-triggered SVG rotation -->
              <div class="relative group/sub find-a-property-dropdown">
                <a href="#" 
                  class="subMenuIconRotate block text-[16px] flex font-light justify-between items-center px-4 py-2 hover:bg-[#082449] hover:text-white w-full">
                  Projects
                  <i class="fa-solid fa-chevron-down ml-2"></i
                </a>
                <!-- Sub-dropdown shown on hover of this group -->
                <div class="absolute left-full top-0 bg-white text-black rounded min-w-[200px] hidden group-hover/sub:block" :class="{ 'hidden': !isScrolled }">
                  <a href="#" class="block font-light px-4 py-2 hover:bg-[#082449] hover:text-white text-[14px]" target="_blank">Heart of Europe</a>
                  <a href="#" class="font-light block px-4 py-2 hover:bg-[#082449] hover:text-white text-[14px]" target="_blank">JLT Marriott</a>
                  <a href="#" class="font-light block px-4 py-2 hover:bg-[#082449] hover:text-white text-[14px]" target="_blank">Lume JVC</a>
                  <a href="" class="block font-light px-4 py-2 hover:bg-[#082449] hover:text-white text-[14px]" target="_blank">HYDE</a>
                  <a href="" class="block px-4 font-light py-2 hover:bg-[#082449] hover:text-white text-[14px]" target="_blank">Society House</a>
                </div>
              </div>
              <!-- Other menu items -->
              <a href="https://stg.codzio.com/property-truck/buy-a-property/" class="block px-4 py-2 hover:bg-[#082449] font-light hover:text-white text-[14px]">Buy</a>
              <a href="#" class="block px-4 py-2 hover:bg-[#082449] font-light hover:text-white text-[14px]">Rent</a>
              <a href="#" class="block px-4 py-2 hover:bg-[#082449] font-light hover:text-white text-[14px]">Holiday Homes</a>
              <a href="#" class="block px-4 py-2 hover:bg-[#082449] font-light hover:text-white text-[14px]">Land</a>
              <a href="" class="block px-4 py-2 hover:bg-[#082449] hover:text-white font-light text-[14px]">List a Property</a>
              <a href="https://stg.codzio.com/property-truck/mortgage-calculator/" class="block px-4 py-2 font-light hover:bg-[#082449] hover:text-white text-[14px]">Mortgages</a>
            </div> 
          </div>
        </nav>
        
        <!-- Logo Center -->
        <a href="{{ url('/') }}" class="logocenterMain w-[7%] min-w-[50px] mx-auto">
          <img src="{{ asset('public/frontend/img/logo/white-icon.png') }}" alt="Logo" class="w-full" data-aos="zoom-in" />
        </a>
        <a href="{{ url('/') }}" class="stickyleftLogo w-[16%] min-w-[50px] mx-auto">
          <img src="{{ asset('public/frontend/img/logo/black-text.png') }}" alt="Logo" class="w-full" data-aos="zoom-in" />
        </a>
        
        <!-- Right Navigation (Desktop) -->
        <nav class="rightNavigationMain hidden md:flex items-center gap-6 font-bold text-white text-sm md:text-md 2xl:text-xl absolute right-0" :class="{ 'hidden': isScrolled }">
          <div class="relative group find-a-truck-dropdown">
            <a href="#" class="inline-flex findATruckA items-center py-1 hover:text-gray-300 text-[18px]">
              Find Truck
              <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" style="width: 25px; height: 25px; margin-left: 14px;" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </a>
            <div class="absolute left-0 top-full bg-white text-black rounded shadow-lg z-10 min-w-[160px] hidden group-hover:block" :class="{ 'hidden': !isScrolled }">
                <!-- Dropdown items -->
                <a href="" class="block font-light px-4 py-2 hover:bg-[#082449] hover:text-white text-[14px]">About Us</a>
                <a href="" class="font-light block px-4 py-2 hover:bg-[#082449] hover:text-white text-[14px]">News</a>
                <a href="#" class="block px-4 py-2 font-light hover:bg-[#082449] hover:text-white text-[14px]">Calculators</a>
                <a href="" class="font-light block px-4 py-2 hover:bg-[#082449] hover:text-white text-[14px]">Contact Us</a>
              </div>
          </div>

          <!-- login profile -->
           <div class="relative group find-a-truck-dropdown loginProfile">
            <a href="#" class="inline-flex findATruckA items-center py-1 hover:text-gray-300 text-[18px]">
              
              @if(!isUserLoggedIn())
              <i class="fa-solid fa-circle-user text-[24px]"></i>
              @else
                @php
                  $avatar = getUserAvatarData(isUserLoggedIn('name'));

                @endphp
                <span class="w-9 h-9 flex items-center justify-center rounded-full {{ $avatar['bgColor'] }} text-white font-semibold text-sm">
                  {{ $avatar['initials'] }}
                </span>
              @endif

              <span class="ml-2">{{ getUserName(isUserLoggedIn('name')) }}</span>

              <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" style="width: 25px; height: 25px; margin-left: 14px;" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </a>
            <div id="account" class="absolute left-0 top-full bg-white text-black rounded shadow-lg z-10 min-w-[160px] hidden group-hover:block">
                @if(!isUserLoggedIn())
                  <a href="#" class="login block px-4 py-2 hover:bg-[#082449] hover:text-white font-light text-[16px]">Login</a>
                  <a href="#" class="register block px-4 py-2 hover:bg-[#082449] hover:text-white font-light text-[16px]">Register</a>
                @else
                  <a href="{{ route('userManageProperty') }}" class="block px-4 py-2 hover:bg-[#082449] hover:text-white font-light text-[16px]">Property</a>
                  <a href="{{ route('userManagePropertyLeads') }}" class="block px-4 py-2 hover:bg-[#082449] hover:text-white font-light text-[16px]">Leads</a>
                  <a href="{{ route('userAccountSettings') }}" class="block px-4 py-2 hover:bg-[#082449] hover:text-white font-light text-[16px]">Account Settings</a>
                  <a href="{{ route('userLogout') }}" class="block px-4 py-2 hover:bg-[#082449] hover:text-white font-light text-[16px]">Logout</a>
                @endif
            </div>
          </div>

          <!-- <a href="#"><img src="https://cdn.prod.website-files.com/6736760549abb9514e976ad5/67385b37d5b1010043d81846_ic_baseline-whatsapp.svg" alt="WhatsApp" class="w-[24px] lg:block hidden" style="filter: brightness(0) invert(1);" /></a> -->
        </nav>
        
        <!-- Hamburger Icon -->
        <div class="hamburger cursor-pointer" :class="{ 'md:block': isScrolled, 'md:hidden': !isScrolled }">
          <div class="flex items-center">
            <a href="#" class="text-[#000] text-[20px] mr-[57px] lg:block hidden">Rent</a>
            <a href="https://stg.codzio.com/property-truck/buy-a-property/" class="text-[#000] text-[20px] mr-[57px] lg:block hidden">Buy</a>
            <a href="https://stg.codzio.com/property-truck/list-a-property" class="text-[#000] text-[20px] mr-[57px] lg:block hidden">List a Property</a>
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="focus:outline-none">
              <svg x-show="!mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="w-[50px] h-[50px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" :class="{ 'text-black': isScrolled, 'text-white': !isScrolled }">
                <g stroke-linecap="round" stroke-linejoin="round">
                  <!-- Top bar (longest) -->
                  <line x1="3" y1="6" x2="21" y2="6" />
                  <!-- Middle bar (medium) -->
                  <line x1="5" y1="12" x2="19" y2="12" />
                  <!-- Bottom bar (shortest) -->
                  <line x1="7" y1="18" x2="17" y2="18" />
                </g>
              </svg>
              <!-- Close Icon -->
              <svg x-show="mobileMenuOpen" style="display: none;" xmlns="http://www.w3.org/2000/svg" class="w-[50px] h-[50px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" :class="{ 'text-black': isScrolled, 'text-white': !isScrolled }">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>
          </div>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div :class="{ 'block': mobileMenuOpen, 'hidden': !mobileMenuOpen }" x-show="mobileMenuOpen" class="w-full md:w-[250px] ml-auto" x-transition>
      <nav class="flex flex-col bg-[#fff] opacity-[95%] text-white font-semibold px-4 py-3 gap-2 rounded-[12px] dropdown">
        <details class="group">
          <summary class="flex items-center justify-between cursor-pointer py-2 border-b border-white/10">
            <span class="text-black font-light" style="font-weight:400">Projects</span>
            <svg class="w-4 h-4 group-open:rotate-180 transition-transform" fill="none" stroke="#000" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </summary>
          <div class="pl-4 pt-1 text-sm text-white/80">
            <a href="#" class="block py-1 text-black font-light" target="_blank">The Heart of Europe</a>
            <a href="#" class="block py-1 text-black font-light" target="_blank">JLT Marriott</a>
            <a href="#" class="block py-1 text-black font-light" target="_blank">Lume JVC</a>
            <a href="#" class="block py-1 text-black font-light" target="_blank">HYDE Residences</a>
            <a href="#" class="block py-1 text-black font-light" target="_blank">Society House</a>
          </div>
        </details>
        <a href="#" class="block font-light py-2 text-black">Holiday Homes</a>
        <a href="#" class="block font-light py-2 text-black">Land</a>
        <a href="#" class="block py-2 font-light text-black">Mortgages</a>
        <a href="#" class="block py-2 font-light text-black">Calculators</a>
      </nav>
    </div>
  </header>
    



