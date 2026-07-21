@extends('vwFrontMaster')

@section('content')

<style type="text/css">
    .btn2 span:first-child{
      transform: translateX(-101%);
      transition: transform .3s ease-in
    }
    .btn2:hover span{
      transform: translateX(0)
    }
    .BtnHover:hover .whiteTexts{
        color:#000;
    }
</style>

<!--banner-->
      <div class="propertyTruckBanner relative lg:h-[420px] h-[250px]">
          <img src="{{ asset('public/frontend/img/') }}/aboutBannerImg.jpeg" class="w-full h-[100%] object-cover object-center">
          <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(270deg,_#08254c,_#0b0c10)] opacity-40 z-10"></div>
          <div class="aboutUsBannerContentr absolute z-[99] top-[0] left-[0] w-full h-full">
              <div class="flex justify-start items-center px-[10%] w-full h-full">
                  <h2 class="text-white lg:text-[40px] text-[32px] text-center w-full">Contact us</h2>
              </div>
          </div>
      </div>
      
      <!--social icons sec-->

    <div class="px-[10%] bg-[url('{{ asset('public/frontend/img/') }}/bg-home.png')] bg-cover bg-no-repeat bg-left lg:pt-20 pt-10 pb-20" style="background-color:#082449;">
        <div class="grid lg:grid-cols-3 grid-cols-1 lg:gap-[4%] gap-[4%] lg:gap-y-[20px] gap-y-[10px] flex-wrap mt-6 lg:mb-20 mb-10 lg:hidden block">
            <div class="bg-white flex gap-[8px] lg:justify-center justify-start items-center transition-transform duration-300 ease-in-out transform hover:scale-110 rounded-[12px] px-6 lg:py-3 py-3 w-[100%]">
                <span class="flex justify-center items-center w-[40px] h-[40px] rounded-[100%] bg-[#082449] border border-[#082449]">
                    <svg class="w-[14px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path fill="#ffffff" d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48L48 64zM0 176L0 384c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-208L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/>
                    </svg>
                </span>
                <h2 class="text-[15px] text-[#082449] font-medium">sales@propertytruck.com</h2>
            </div>
            <div class="bg-white flex gap-[8px] lg:justify-center justify-start items-center transition-transform duration-300 ease-in-out transform hover:scale-110 rounded-[12px] px-6 lg:py-3 py-3 w-[100%]">
                <span class="flex justify-center items-center w-[40px] h-[40px] rounded-[100%] bg-[#082449] border border-[#082449]">
                    <svg class="w-[14px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path fill="#ffffff" d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/>
                    </svg>
                </span>
                <h2 class="text-[15px] text-[#082449] font-medium">+971 50 971 1314</h2>
            </div>
            <div class="bg-white flex gap-[8px] lg:justify-center justify-start items-center transition-transform duration-300 ease-in-out transform hover:scale-110 rounded-[12px] px-6 lg:py-3 py-3 w-[100%]">
                <span class="flex justify-center items-center w-[40px] h-[40px] rounded-[100%] bg-[#082449] border border-[#082449]">
                    <svg class="w-[14px]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                    <!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                    <path fill="#ffffff" d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/>
                    </svg>
                </span>
                <h2 class="text-[15px] text-[#082449] font-medium">Al Qusais, Dubai- UAE</h2>
            </div>
        </div>
        <div class="contactFormRightSec grid lg:grid-cols-[50%_auto] grid-cols-1 lg:gap-[100px] gap-[30px]">
           <div class="formArea">
              <div class="content w-full w-[100%]">
                 <h2 class="text-lg mb-10 sm:text-lg md:text-xl lg:text-2xl 2xl:text-3xl text-white font-bold leading-normal w-full">Looking to advertise a property? We can help.</h2>
              </div>
              <form id="contactForm" action="{{ route('contactForm') }}">
                 <div class="form flex flex-wrap justify-between gap-y-5 w-full ">
                    <div class="w-full md:w-[31%]">
                       <input name="name" type="text" placeholder="Enter Full Name" class="bg-white px-4 text-md py-2 rounded-lg w-full">
                       <span class="error nameErr"></span>
                    </div>
                    <div class="w-full md:w-[31%]">
                       <input name="email" type="email" placeholder="Enter Full Email" class="bg-white px-4 py-2 text-md rounded-lg w-full">
                       <span class="error emailErr"></span>
                    </div>
                    <div class="w-full md:w-[31%]">
                       <input name="phone" type="phone" placeholder="Phone Number" class="bg-white px-4 py-2 rounded-lg text-md w-full">
                       <span class="error phoneErr"></span>
                    </div>
                    <div class="w-full">
                       <textarea name="message" id="" placeholder="What are you looking for?" class="bg-white px-4 py-2 text-md rounded-lg w-full min-h-[100px]"></textarea>
                       <span class="error messageErr"></span>
                    </div>
                    <input type="hidden" name="page" value="{{ $page }}">
                    <!-- <button class="text-sm sm:txet-sm md:txet-md lg:text-md 2xl:text-lg text-[#082449] font-bold px-10 py-2 rounded-lg bg-[#fff] border-2 border-[#fff] inline-block cursor-pointer">SUBMIT</button> -->

                    <button id="contactFormBtn" type="submit" class="btn2 mt-2 px-10 py-3 relative border border-white uppercase font-semibold tracking-wider leading-none overflow-hidden rounded-[0.25rem] BtnHover" type="button">
                      <span class="absolute inset-0 bg-white text-[#000]"></span>
                          <span class="absolute inset-0 flex justify-center items-center font-bold text-[#fff] whiteTexts"> 
                            Submit
                          </span>
                      Submit
                    </button>

                    <span class="text-sm sm:text-sm md:text-sm lg:text-sm 2xl:text-md text-white block w-full">I confirm that I have read and accept the Privacy Policy and Personal Data Processing Guidelines.</span>
                 </div>
              </form>
           </div>
           <div class="bg-white w-[100%]">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3610.4308193414763!2d55.26449807408061!3d25.188689832047626!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f69cd8f669cbf%3A0x1086c324a5946077!2sThe%20Opus%20by%20OMNIYAT%20designed%20by%20Zaha%20Hadid!5e0!3m2!1sen!2sin!4v1744808187797!5m2!1sen!2sin" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="w-full h-full object-center"></iframe>
           </div>
       </div>
    </div>

@endsection