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
    </style>
      <!--banner-->
      <div class="propertyTruckBanner relative lg:h-[420px] h-[250px]">
          <img src="{{ asset('public/frontend/img/') }}/aboutBanner.jpg" class="w-full h-[100%] object-cover object-center">
          <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(270deg,_#08254c,_#0b0c10)] opacity-40 z-10"></div>
          <div class="aboutUsBannerContentr absolute z-[99] top-[0] left-[0] w-full h-full">
              <div class="flex justify-start items-center px-[10%] w-full h-full">
                  <h2 class="text-white lg:text-[40px] text-[32px] text-center w-full">About us</h2>
              </div>
          </div>
      </div>
      
      <!--inner content-->
      <div class="InnerContent px-[10%] lg:mt-20 mt-10">
          <p class="mb-5 lg:text-[20px] text-[15px]">At <strong>Property Truck</strong> we’re redefining the way people connect with real estate. As a trusted online platform, we bridge the gap between property sellers and end users, making property discovery simple, fast, and transparent.</p>
          <p class="lg:text-[20px] text-[15px]">Our mission is to empower buyers and investors with the widest range of verified property listings—residential, commercial, and everything in between—while delivering expert guidance every step of the way. Whether you’re searching for your dream home or the right investment opportunity, we offer curated options that match your needs, budget, and lifestyle.</p>
      </div>
      
      <!--why choose sec-->
      <div class="whyChooseSec px-[10%]">
           <h2 class="text-black lg:text-[34px] text-[28px] lg:mt-20 mt-10 mb-5 text-center">Why Choose Us?</h2>
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-10 lg:gap-[18px] gap-[10px] py-5 ListAPropertyCardSec">
            	<div class="card white relative lg:p-[27px] pt-[15px] pb-[36px] pl-[20px] pr-[20px] rounded-[10px] cursor-pointer transition-all duration-400 ease-[cubic-bezier(0.4,0,0.2,1)] border-2 border-[var(--marineBlue)]">
            		<div class="card-content relative z-10 translate-y-2 transition-all duration-300 ease-in hover:translate-y-0">
            			<h2 class="mb-3 text-center text-2xl lg:text-[22px] lg:h-[70px] h-auto text-left font-bold">Expert Team, Veteran Insights</h2>
            			<p class="text-base leading-relaxed">Our experienced team of real estate professionals brings decades of on-ground and digital market expertise. We understand trends, locations, pricing strategies, and what truly matters when making a real estate decision.</p>
            		</div>
            	</div>
            	<div class="card white relative lg:p-[27px] pt-[15px] pb-[36px] pl-[20px] pr-[20px] rounded-[10px] cursor-pointer transition-all duration-400 ease-[cubic-bezier(0.4,0,0.2,1)] border-2 border-[var(--marineBlue)]">
            		<div class="card-content relative z-10 translate-y-2 transition-all duration-300 ease-in hover:translate-y-0">
            		<h2 class="mb-3 text-center text-2xl lg:text-[22px] lg:h-[70px] h-auto text-left font-bold">Faster, Smarter Service</h2>
            		<p class="text-base leading-relaxed">Time is of the essence in real estate. That’s why our process is built around speed, accuracy, and convenience—so you can discover, compare, and close deals faster than ever before.</p>
            		</div>
            	</div>
            	<div class="card white relative lg:p-[27px] pt-[15px] pb-[36px] pl-[20px] pr-[20px] rounded-[10px] cursor-pointer transition-all duration-400 ease-[cubic-bezier(0.4,0,0.2,1)] border-2 border-[var(--marineBlue)]">
            	<div class="card-content relative z-10 translate-y-2 transition-all duration-300 ease-in hover:translate-y-0">
            		<h2 class="mb-3 text-center text-2xl lg:text-[22px] lg:h-[70px] h-auto text-left font-bold">Wider Property Options</h2>
            		<p class="text-base leading-relaxed">With a vast network of property listings from multiple verified sellers and developers, we offer more choices in one place—saving you hours of effort and helping you find the perfect match effortlessly.</p>
            	</div>
            	</div>
            	<div class="card white relative lg:p-[27px] pt-[15px] pb-[36px] pl-[20px] pr-[20px] rounded-[10px] cursor-pointer transition-all duration-400 ease-[cubic-bezier(0.4,0,0.2,1)] border-2 border-[var(--marineBlue)]">
            	<div class="card-content relative z-10 translate-y-2 transition-all duration-300 ease-in hover:translate-y-0">
            		<h2 class="mb-3 text-center text-2xl lg:text-[22px] lg:h-[70px] h-auto text-left font-bold">Transparent & Authentic</h2>
            		<p class="text-base leading-relaxed">We believe in honest dealings, verified information, and clear communication. With us, what you see is what you get—no hidden surprises.</p>
            	</div>
            	</div>
            </div>
           <!--<div class="flex justify-center gap-[18px] gap-y-[20px] flex-wrap my-16">-->
           <!--    <div class="bg-white transition-transform duration-300 ease-in-out transform hover:scale-110 shadow-[0px_0px_12px_0px_#ccc] rounded-[6px] p-5 lg:w-[23.5%] w-[100%]">-->
           <!--        <h2 class="mb-5 text-[24px] text-[#082449]">Expert Team, Veteran Insights</h2>-->
           <!--        <p class="text-[16px]">Our experienced team of real estate professionals brings decades of on-ground and digital market expertise. We understand trends, locations, pricing strategies, and what truly matters when making a real estate decision.</p>-->
           <!--     </div>-->
           <!--     <div class="bg-white transition-transform duration-300 ease-in-out transform hover:scale-110 shadow-[0px_0px_12px_0px_#ccc] rounded-[6px] p-5 lg:w-[23.5%] w-[100%]">-->
           <!--        <h2 class="mb-5 text-[24px] text-[#082449]">Faster, Smarter Service</h2>-->
           <!--        <p class="text-[16px]">Time is of the essence in real estate. That’s why our process is built around speed, accuracy, and convenience—so you can discover, compare, and close deals faster than ever before.</p>-->
           <!--     </div>-->
           <!--     <div class="bg-white transition-transform duration-300 ease-in-out transform hover:scale-110 shadow-[0px_0px_12px_0px_#ccc] rounded-[6px] p-5 lg:w-[23.5%] w-[100%]">-->
           <!--        <h2 class="mb-5 text-[24px] text-[#082449]">Wider Property Options</h2>-->
           <!--        <p class="text-[16px]">With a vast network of property listings from multiple verified sellers and developers, we offer more choices in one place—saving you hours of effort and helping you find the perfect match effortlessly.</p>-->
           <!--     </div>-->
           <!--     <div class="bg-white transition-transform duration-300 ease-in-out transform hover:scale-110  shadow-[0px_0px_12px_0px_#ccc] rounded-[6px] p-5 lg:w-[23.5%] w-[100%]">-->
           <!--        <h2 class="mb-5 text-[24px] text-[#082449]">Transparent & Authentic</h2>-->
           <!--        <p class="text-[16px]">We believe in honest dealings, verified information, and clear communication. With us, what you see is what you get—no hidden surprises.</p>-->
           <!--     </div>-->
           <!--</div>-->
      </div>
      
      <div class="InnerContent px-[10%] lg:my-20 my-10">
          <p class="mb-5 lg:text-[20px] text-[15px]">Join thousands of satisfied users who’ve made smarter property decisions with our platform. At <strong>Property Truck,</strong> we’re not just about listings—we’re about making real estate work for you.</p>
      </div>

@endsection