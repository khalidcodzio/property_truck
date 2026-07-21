@extends('vwFrontMaster')

@section('content')

<style>
        .whyChooseSec .card:hover{
            background:hsl(213, 96%, 18%);
        }
        .whyChooseSec .card:hover .card-content h2{
            color:#fff;
        }
        .whyChooseSec .card:hover .card-content p{
            color:#fff;
        }
        .whyChooseSec .card{
            transition:all .5s linear;
        }
        .whyChooseSec .card h2 {
            font-size:19px;
        }
        .whyChooseSec .card .leading-relaxed {
            font-size:15px;
        }
        .slick-dotted.slick-slider{
            margin-bottom:0!important;
        }
        .listingSlider .slick-arrow{
            z-index:999999!important;
        }
        
    </style>
      <!--banner-->
      <div class="propertyTruckBanner relative lg:h-[420px] h-[250px]">
          <img src="{{ asset('public/frontend/img/') }}/aboutBanner.jpg" class="w-full h-[100%] object-cover object-center">
          <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(270deg,_#08254c,_#0b0c10)] opacity-40 z-10"></div>
          <div class="aboutUsBannerContentr absolute z-[99] top-[0] left-[0] w-full h-full">
              <div class="flex justify-start items-center px-[10%] w-full h-full">
                  <h2 class="text-white lg:text-[40px] text-[32px] text-center w-full">Buy a Property</h2>
              </div>
          </div>
      </div>
      
      <!--listing sec-->
      <div class="listingSecMain grid lg:grid-cols-[22%_75%] grid-cols-1 lg:gap-[3%] gap-[50px] px-[5%] my-10">
         <div class="litingLeftSec">
             <div class="bg-white [box-shadow:rgba(100,_100,_111,_0.2)_0px_7px_29px_0px] rounded-[17px] lg:p-[20px] p-[12px]">
                 <h2 class="font-bold mb-5 text-[20px]" style="text-transform:uppercase;">Apply Filters</h2>
                 <div class="filters">
                     <div class="flex items-center justify-between">
                         <h2 cass="font-bold lg:text-[32px] text-[22px] font-bold" style="font-weight:bold;">Type of property</h2>
                         <h2 cass="font-bold lg:text-[32px] text-[22px]" style="color:#005ca8;">Clear <i class="fa-solid fa-chevron-up"></i></h2>
                     </div>
                     <div class="flex direction-col flex-wrap gap-[10px] mt-9">
                     <a href="#" class="lg:text-[14px] flex items-center text-[13px] rounded-[32px] px-[10px] py-[7px] text-[#000] border-1 border-solid border-[#000]"><span style="margin:-1px 5px 0 0; position:relative;">+</span> Independent House/Villa</a>
                     <a href="#" class="lg:text-[14px] flex items-center text-[13px] rounded-[32px] px-[10px] py-[7px] text-[#000] border-1 border-solid border-[#000]"><span style="margin:-1px 5px 0 0; position:relative;">+</span> Residential Land</a>
                     <a href="#" class="lg:text-[14px] flex items-center text-[13px] rounded-[32px] px-[10px] py-[7px] text-[#000] border-1 border-solid border-[#000]"><span style="margin:-1px 5px 0 0; position:relative;">+</span> Residential Apartment</a>
                     <a href="#" class="lg:text-[14px] flex items-center text-[13px] rounded-[32px] px-[10px] py-[7px] text-[#000] border-1 border-solid border-[#000]"><span style="margin:-1px 5px 0 0; position:relative;">+</span> Independent/Builder Floor</a>
                     <a href="#" class="lg:text-[14px] flex items-center text-[13px] rounded-[32px] px-[10px] py-[7px] text-[#000] border-1 border-solid border-[#000]"><span style="margin:-1px 5px 0 0; position:relative;">+</span> 1 RK/ Studio Apartment</a>
                 </div>
                </div>
                <div class="filters mt-12">
                     <div class="flex items-center justify-between">
                         <h2 cass="font-bold lg:text-[32px] text-[22px] font-bold" style="font-weight:bold;">Type of property</h2>
                         <h2 cass="font-bold lg:text-[32px] text-[22px]" style="color:#005ca8;">Clear <i class="fa-solid fa-chevron-up"></i></h2>
                     </div>
                     <div class="flex direction-col flex-wrap gap-[10px] mt-9">
                     <a href="#" class="lg:text-[14px] flex items-center text-[13px] rounded-[32px] px-[10px] py-[7px] text-[#000] border-1 border-solid border-[#000]"><span style="margin:-1px 5px 0 0; position:relative;">+</span> Independent House/Villa</a>
                     <a href="#" class="lg:text-[14px] flex items-center text-[13px] rounded-[32px] px-[10px] py-[7px] text-[#000] border-1 border-solid border-[#000]"><span style="margin:-1px 5px 0 0; position:relative;">+</span> Residential Land</a>
                     <a href="#" class="lg:text-[14px] flex items-center text-[13px] rounded-[32px] px-[10px] py-[7px] text-[#000] border-1 border-solid border-[#000]"><span style="margin:-1px 5px 0 0; position:relative;">+</span> Residential Apartment</a>
                     <a href="#" class="lg:text-[14px] flex items-center text-[13px] rounded-[32px] px-[10px] py-[7px] text-[#000] border-1 border-solid border-[#000]"><span style="margin:-1px 5px 0 0; position:relative;">+</span> Independent/Builder Floor</a>
                     <a href="#" class="lg:text-[14px] flex items-center text-[13px] rounded-[32px] px-[10px] py-[7px] text-[#000] border-1 border-solid border-[#000]"><span style="margin:-1px 5px 0 0; position:relative;">+</span> 1 RK/ Studio Apartment</a>
                 </div>
                </div>
           </div>
             <!--tab sec-->
         </div>
         <div class="containers">
            <a href="https://stg.codzio.com/property-truck/propert-detail/"><div class="bg-white rounded-[17px] shadow-lg border-1 border-solid border-white flex flex-col md:flex-row gap-[28px] items-center mb-5">
              <div class="relative md:w-[35%] w-[100%]">
                <div class="listingSlider">
                  <div class="rounded-[17px_0px_0px_17px]"><img src="{{ asset('public/frontend/img/') }}/listingSlideImg.jpg" alt="Apartment Image 1" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                  <div class="rounded-[17px_0px_0px_17px]"><img src="https://dbz-images.dubizzle.com/images/2025/04/17/9252ff94-c7f7-427c-a520-2b87d058ab5f/8af070056263440a81251d3bcae53dfa-.jpg?impolicy=lpv" alt="Apartment Image 2" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                  <div class="rounded-[17px_0px_0px_17px]"><img src="{{ asset('public/frontend/img/') }}/listingSlideImg.jpg" alt="Apartment Image 3" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                </div>
                <span class="absolute top-2 left-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">Verified</span>
              </div>
              <div class="md:w-[65%] w-[100%] lg:p-0 p-4">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">AED 2,000,000</h2>
                <p class="text-gray-600 font-bold mb-3">Apartment</p>
                <div class="flex items-center space-x-4 mt-2">
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bed_space.svg" width="16" height="16" alt="No of Beds" class="mr-3"> 2 beds</span>
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bath.svg" width="16" height="16" alt="No of Bathrooms" class="mr-3"> 3 baths</span>
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/size.svg" width="16" height="16" alt="Size Information" class="mr-3"> 1,460 sqft</span>
                </div>
                <h2 class="text-gray-700 font-bold my-4">POOL AND PARK VIEW | HIGH FLOOR | SPACIOUS</h2>
                <h3 class="text-gray-600 flex items-center"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/location_outlined.svg" width="13" height="16" alt="location" class="mr-3">Acacia B, Acacia, Park Heights, Dubai Hills Estate, Dubai</h3>
                <div class="flex justify-between items-end">
                    <div class="flex space-x-4 mt-4">
                  <button class="bg-[#3a88ef14] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/mailOutline.svg" width="20px" height="20px" alt="Send an Email" class="mr-3">Email</button>
                  <button class="bg-[#ffedea80] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/phoneOutline.svg" width="20px" height="20px" alt="Call Now" class="mr-3">Call</button>
                  <button class="bg-[#43bb3f1a] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/whatsapp2.svg" width="20px" height="20px" alt="Chat on WhatsApp" class="mr-3"></button>
                </div>
                <div data-testid="profile-link" href="https://uae.dubizzle.com/property-agencies/la-capitale-real-estate-broker-375/" style="color: unset; text-decoration: none;" class="lg:ml-0 ml-2 lg:mr-[18px] mr-[0]"><img data-testid="agent_logo" alt="La Capitale Real Estate Broker" loading="lazy" width="60" height="60" decoding="async" data-nimg="1" class="sc-b54c694c-0 dsSBJm w-[80px]" src="https://dbz-images.dubizzle.com/profiles/property_agency/2024/09/06/d3679eb398564d318df053c5de741d89-.jpg?impolicy=agency" style="color: transparent;"></div>
                </div>
              </div>
            </div>
            </a>
            <a href="https://stg.codzio.com/property-truck/propert-detail/"><div class="bg-white rounded-[17px] shadow-lg border-1 border-solid border-white flex flex-col md:flex-row gap-[28px] items-center mb-5">
              <div class="relative md:w-[35%] w-[100%]">
                <div class="listingSlider">
                  <div class="rounded-[17px_0px_0px_17px]"><img src="{{ asset('public/frontend/img/') }}/listingSlideImg.jpg" alt="Apartment Image 1" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                  <div class="rounded-[17px_0px_0px_17px]"><img src="https://dbz-images.dubizzle.com/images/2025/04/17/9252ff94-c7f7-427c-a520-2b87d058ab5f/8af070056263440a81251d3bcae53dfa-.jpg?impolicy=lpv" alt="Apartment Image 2" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                  <div class="rounded-[17px_0px_0px_17px]"><img src="{{ asset('public/frontend/img/') }}/listingSlideImg.jpg" alt="Apartment Image 3" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                </div>
                <span class="absolute top-2 left-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">Verified</span>
              </div>
              <div class="md:w-[65%] w-[100%] lg:p-0 p-4">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">AED 2,000,000</h2>
                <p class="text-gray-600 font-bold mb-3">Apartment</p>
                <div class="flex items-center space-x-4 mt-2">
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bed_space.svg" width="16" height="16" alt="No of Beds" class="mr-3"> 2 beds</span>
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bath.svg" width="16" height="16" alt="No of Bathrooms" class="mr-3"> 3 baths</span>
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/size.svg" width="16" height="16" alt="Size Information" class="mr-3"> 1,460 sqft</span>
                </div>
                <h2 class="text-gray-700 font-bold my-4">POOL AND PARK VIEW | HIGH FLOOR | SPACIOUS</h2>
                <h3 class="text-gray-600 flex items-center"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/location_outlined.svg" width="13" height="16" alt="location" class="mr-3">Acacia B, Acacia, Park Heights, Dubai Hills Estate, Dubai</h3>
                <div class="flex justify-between items-end">
                    <div class="flex space-x-4 mt-4">
                  <button class="bg-[#3a88ef14] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/mailOutline.svg" width="20px" height="20px" alt="Send an Email" class="mr-3">Email</button>
                  <button class="bg-[#ffedea80] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/phoneOutline.svg" width="20px" height="20px" alt="Call Now" class="mr-3">Call</button>
                  <button class="bg-[#43bb3f1a] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/whatsapp2.svg" width="20px" height="20px" alt="Chat on WhatsApp" class="mr-3"></button>
                </div>
                <div data-testid="profile-link" href="https://uae.dubizzle.com/property-agencies/la-capitale-real-estate-broker-375/" style="color: unset; text-decoration: none;" class="lg:ml-0 ml-2 lg:mr-[18px] mr-[0]"><img data-testid="agent_logo" alt="La Capitale Real Estate Broker" loading="lazy" width="60" height="60" decoding="async" data-nimg="1" class="sc-b54c694c-0 dsSBJm w-[80px]" src="https://dbz-images.dubizzle.com/profiles/property_agency/2024/09/06/d3679eb398564d318df053c5de741d89-.jpg?impolicy=agency" style="color: transparent;"></div>
                </div>
              </div>
            </div>
            </a>
            <a href="https://stg.codzio.com/property-truck/propert-detail/"><div class="bg-white rounded-[17px] shadow-lg border-1 border-solid border-white flex flex-col md:flex-row gap-[28px] items-center mb-5">
              <div class="relative md:w-[35%] w-[100%]">
                <div class="listingSlider">
                  <div class="rounded-[17px_0px_0px_17px]"><img src="{{ asset('public/frontend/img/') }}/listingSlideImg.jpg" alt="Apartment Image 1" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                  <div class="rounded-[17px_0px_0px_17px]"><img src="https://dbz-images.dubizzle.com/images/2025/04/17/9252ff94-c7f7-427c-a520-2b87d058ab5f/8af070056263440a81251d3bcae53dfa-.jpg?impolicy=lpv" alt="Apartment Image 2" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                  <div class="rounded-[17px_0px_0px_17px]"><img src="{{ asset('public/frontend/img/') }}/listingSlideImg.jpg" alt="Apartment Image 3" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                </div>
                <span class="absolute top-2 left-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">Verified</span>
              </div>
              <div class="md:w-[65%] w-[100%] lg:p-0 p-4">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">AED 2,000,000</h2>
                <p class="text-gray-600 font-bold mb-3">Apartment</p>
                <div class="flex items-center space-x-4 mt-2">
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bed_space.svg" width="16" height="16" alt="No of Beds" class="mr-3"> 2 beds</span>
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bath.svg" width="16" height="16" alt="No of Bathrooms" class="mr-3"> 3 baths</span>
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/size.svg" width="16" height="16" alt="Size Information" class="mr-3"> 1,460 sqft</span>
                </div>
                <h2 class="text-gray-700 font-bold my-4">POOL AND PARK VIEW | HIGH FLOOR | SPACIOUS</h2>
                <h3 class="text-gray-600 flex items-center"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/location_outlined.svg" width="13" height="16" alt="location" class="mr-3">Acacia B, Acacia, Park Heights, Dubai Hills Estate, Dubai</h3>
                <div class="flex justify-between items-end">
                    <div class="flex space-x-4 mt-4">
                  <button class="bg-[#3a88ef14] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/mailOutline.svg" width="20px" height="20px" alt="Send an Email" class="mr-3">Email</button>
                  <button class="bg-[#ffedea80] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/phoneOutline.svg" width="20px" height="20px" alt="Call Now" class="mr-3">Call</button>
                  <button class="bg-[#43bb3f1a] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/whatsapp2.svg" width="20px" height="20px" alt="Chat on WhatsApp" class="mr-3"></button>
                </div>
                <div data-testid="profile-link" href="https://uae.dubizzle.com/property-agencies/la-capitale-real-estate-broker-375/" style="color: unset; text-decoration: none;" class="lg:ml-0 ml-2 lg:mr-[18px] mr-[0]"><img data-testid="agent_logo" alt="La Capitale Real Estate Broker" loading="lazy" width="60" height="60" decoding="async" data-nimg="1" class="sc-b54c694c-0 dsSBJm w-[80px]" src="https://dbz-images.dubizzle.com/profiles/property_agency/2024/09/06/d3679eb398564d318df053c5de741d89-.jpg?impolicy=agency" style="color: transparent;"></div>
                </div>
              </div>
            </div>
            </a>
            <a href="https://stg.codzio.com/property-truck/propert-detail/"><div class="bg-white rounded-[17px] shadow-lg border-1 border-solid border-white flex flex-col md:flex-row gap-[28px] items-center mb-5">
              <div class="relative md:w-[35%] w-[100%]">
                <div class="listingSlider">
                  <div class="rounded-[17px_0px_0px_17px]"><img src="{{ asset('public/frontend/img/') }}/listingSlideImg.jpg" alt="Apartment Image 1" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                  <div class="rounded-[17px_0px_0px_17px]"><img src="https://dbz-images.dubizzle.com/images/2025/04/17/9252ff94-c7f7-427c-a520-2b87d058ab5f/8af070056263440a81251d3bcae53dfa-.jpg?impolicy=lpv" alt="Apartment Image 2" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                  <div class="rounded-[17px_0px_0px_17px]"><img src="{{ asset('public/frontend/img/') }}/listingSlideImg.jpg" alt="Apartment Image 3" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                </div>
                <span class="absolute top-2 left-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">Verified</span>
              </div>
              <div class="md:w-[65%] w-[100%] lg:p-0 p-4">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">AED 2,000,000</h2>
                <p class="text-gray-600 font-bold mb-3">Apartment</p>
                <div class="flex items-center space-x-4 mt-2">
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bed_space.svg" width="16" height="16" alt="No of Beds" class="mr-3"> 2 beds</span>
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bath.svg" width="16" height="16" alt="No of Bathrooms" class="mr-3"> 3 baths</span>
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/size.svg" width="16" height="16" alt="Size Information" class="mr-3"> 1,460 sqft</span>
                </div>
                <h2 class="text-gray-700 font-bold my-4">POOL AND PARK VIEW | HIGH FLOOR | SPACIOUS</h2>
                <h3 class="text-gray-600 flex items-center"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/location_outlined.svg" width="13" height="16" alt="location" class="mr-3">Acacia B, Acacia, Park Heights, Dubai Hills Estate, Dubai</h3>
                <div class="flex justify-between items-end">
                    <div class="flex space-x-4 mt-4">
                  <button class="bg-[#3a88ef14] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/mailOutline.svg" width="20px" height="20px" alt="Send an Email" class="mr-3">Email</button>
                  <button class="bg-[#ffedea80] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/phoneOutline.svg" width="20px" height="20px" alt="Call Now" class="mr-3">Call</button>
                  <button class="bg-[#43bb3f1a] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/whatsapp2.svg" width="20px" height="20px" alt="Chat on WhatsApp" class="mr-3"></button>
                </div>
                <div data-testid="profile-link" href="https://uae.dubizzle.com/property-agencies/la-capitale-real-estate-broker-375/" style="color: unset; text-decoration: none;" class="lg:ml-0 ml-2 lg:mr-[18px] mr-[0]"><img data-testid="agent_logo" alt="La Capitale Real Estate Broker" loading="lazy" width="60" height="60" decoding="async" data-nimg="1" class="sc-b54c694c-0 dsSBJm w-[80px]" src="https://dbz-images.dubizzle.com/profiles/property_agency/2024/09/06/d3679eb398564d318df053c5de741d89-.jpg?impolicy=agency" style="color: transparent;"></div>
                </div>
              </div>
            </div>
            </a>
            <a href="https://stg.codzio.com/property-truck/propert-detail/"><div class="bg-white rounded-[17px] shadow-lg border-1 border-solid border-white flex flex-col md:flex-row gap-[28px] items-center mb-5">
              <div class="relative md:w-[35%] w-[100%]">
                <div class="listingSlider">
                  <div class="rounded-[17px_0px_0px_17px]"><img src="{{ asset('public/frontend/img/') }}/listingSlideImg.jpg" alt="Apartment Image 1" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                  <div class="rounded-[17px_0px_0px_17px]"><img src="https://dbz-images.dubizzle.com/images/2025/04/17/9252ff94-c7f7-427c-a520-2b87d058ab5f/8af070056263440a81251d3bcae53dfa-.jpg?impolicy=lpv" alt="Apartment Image 2" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                  <div class="rounded-[17px_0px_0px_17px]"><img src="{{ asset('public/frontend/img/') }}/listingSlideImg.jpg" alt="Apartment Image 3" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                </div>
                <span class="absolute top-2 left-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">Verified</span>
              </div>
              <div class="md:w-[65%] w-[100%] lg:p-0 p-4">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">AED 2,000,000</h2>
                <p class="text-gray-600 font-bold mb-3">Apartment</p>
                <div class="flex items-center space-x-4 mt-2">
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bed_space.svg" width="16" height="16" alt="No of Beds" class="mr-3"> 2 beds</span>
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bath.svg" width="16" height="16" alt="No of Bathrooms" class="mr-3"> 3 baths</span>
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/size.svg" width="16" height="16" alt="Size Information" class="mr-3"> 1,460 sqft</span>
                </div>
                <h2 class="text-gray-700 font-bold my-4">POOL AND PARK VIEW | HIGH FLOOR | SPACIOUS</h2>
                <h3 class="text-gray-600 flex items-center"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/location_outlined.svg" width="13" height="16" alt="location" class="mr-3">Acacia B, Acacia, Park Heights, Dubai Hills Estate, Dubai</h3>
                <div class="flex justify-between items-end">
                    <div class="flex space-x-4 mt-4">
                  <button class="bg-[#3a88ef14] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/mailOutline.svg" width="20px" height="20px" alt="Send an Email" class="mr-3">Email</button>
                  <button class="bg-[#ffedea80] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/phoneOutline.svg" width="20px" height="20px" alt="Call Now" class="mr-3">Call</button>
                  <button class="bg-[#43bb3f1a] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/whatsapp2.svg" width="20px" height="20px" alt="Chat on WhatsApp" class="mr-3"></button>
                </div>
                <div data-testid="profile-link" href="https://uae.dubizzle.com/property-agencies/la-capitale-real-estate-broker-375/" style="color: unset; text-decoration: none;" class="lg:ml-0 ml-2 lg:mr-[18px] mr-[0]"><img data-testid="agent_logo" alt="La Capitale Real Estate Broker" loading="lazy" width="60" height="60" decoding="async" data-nimg="1" class="sc-b54c694c-0 dsSBJm w-[80px]" src="https://dbz-images.dubizzle.com/profiles/property_agency/2024/09/06/d3679eb398564d318df053c5de741d89-.jpg?impolicy=agency" style="color: transparent;"></div>
                </div>
              </div>
            </div>
            </a>
            <a href="https://stg.codzio.com/property-truck/propert-detail/"><div class="bg-white rounded-[17px] shadow-lg border-1 border-solid border-white flex flex-col md:flex-row gap-[28px] items-center mb-5">
              <div class="relative md:w-[35%] w-[100%]">
                <div class="listingSlider">
                  <div class="rounded-[17px_0px_0px_17px]"><img src="{{ asset('public/frontend/img/') }}/listingSlideImg.jpg" alt="Apartment Image 1" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                  <div class="rounded-[17px_0px_0px_17px]"><img src="https://dbz-images.dubizzle.com/images/2025/04/17/9252ff94-c7f7-427c-a520-2b87d058ab5f/8af070056263440a81251d3bcae53dfa-.jpg?impolicy=lpv" alt="Apartment Image 2" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                  <div class="rounded-[17px_0px_0px_17px]"><img src="{{ asset('public/frontend/img/') }}/listingSlideImg.jpg" alt="Apartment Image 3" class="w-full h-64 object-cover rounded-[17px_0px_0px_17px]"></div>
                </div>
                <span class="absolute top-2 left-2 bg-green-500 text-white text-xs font-bold px-2 py-1 rounded">Verified</span>
              </div>
              <div class="md:w-[65%] w-[100%] lg:p-0 p-4">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">AED 2,000,000</h2>
                <p class="text-gray-600 font-bold mb-3">Apartment</p>
                <div class="flex items-center space-x-4 mt-2">
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bed_space.svg" width="16" height="16" alt="No of Beds" class="mr-3"> 2 beds</span>
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bath.svg" width="16" height="16" alt="No of Bathrooms" class="mr-3"> 3 baths</span>
                  <span class="flex items-center font-medium"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/size.svg" width="16" height="16" alt="Size Information" class="mr-3"> 1,460 sqft</span>
                </div>
                <h2 class="text-gray-700 font-bold my-4">POOL AND PARK VIEW | HIGH FLOOR | SPACIOUS</h2>
                <h3 class="text-gray-600 flex items-center"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/location_outlined.svg" width="13" height="16" alt="location" class="mr-3">Acacia B, Acacia, Park Heights, Dubai Hills Estate, Dubai</h3>
                <div class="flex justify-between items-end">
                    <div class="flex space-x-4 mt-4">
                  <button class="bg-[#3a88ef14] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/mailOutline.svg" width="20px" height="20px" alt="Send an Email" class="mr-3">Email</button>
                  <button class="bg-[#ffedea80] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/phoneOutline.svg" width="20px" height="20px" alt="Call Now" class="mr-3">Call</button>
                  <button class="bg-[#43bb3f1a] text-black px-4 py-2 rounded flex"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/whatsapp2.svg" width="20px" height="20px" alt="Chat on WhatsApp" class="mr-3"></button>
                </div>
                <div data-testid="profile-link" href="https://uae.dubizzle.com/property-agencies/la-capitale-real-estate-broker-375/" style="color: unset; text-decoration: none;" class="lg:ml-0 ml-2 lg:mr-[18px] mr-[0]"><img data-testid="agent_logo" alt="La Capitale Real Estate Broker" loading="lazy" width="60" height="60" decoding="async" data-nimg="1" class="sc-b54c694c-0 dsSBJm w-[80px]" src="https://dbz-images.dubizzle.com/profiles/property_agency/2024/09/06/d3679eb398564d318df053c5de741d89-.jpg?impolicy=agency" style="color: transparent;"></div>
                </div>
              </div>
            </div>
            </a>
            
            
            
      </div>
      </div>

@endsection