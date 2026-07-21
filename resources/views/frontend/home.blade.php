@extends('vwFrontMaster')

@section('content')


<style>
    .logoSlider .slick-slide img{
        width:72%;
        margin:auto;
    }
    @media (max-width:767px){
        .logoSlider .slick-slide img{
            width:60%;
            margin:auto;
        }
        .projectSlider .project:before{
            width:121%;
            height:90%;
        }
        .mobile-logo-slider .slick-slide img {
            margin:0 auto 20px;
        }
    }
    .logoSlider {
      visibility: hidden;
    }
    .logoSlider.slick-initialized {
      visibility: visible;
    }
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
	<div class="bg-[image:linear-gradient(270deg,_#08254c,_#0b0c10)]" data-aos="fade-up-left">
	  	<div class="relative w-full lg:h-screen h-[320px] overflow-hidden" data-aos="fade-up-left">
          <!-- Background Video -->
          <video
            autoplay
            muted
            loop
            playsinline
            class="absolute top-0 left-0 w-full h-full object-cover z-0"
          >
            <source src="{{ asset('public/frontend/img/') }}/banner-video1.mp4" type="video/mp4" />
            Your browser does not support the video tag.
          </video>
        
          <!-- Optional Gradient Overlay -->
          <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(270deg,_#08254c,_#0b0c10)] opacity-10 z-10"></div>
        
          <!-- Content on top of video -->
          <div class="relative z-20 banner md:pt-[15%] pt-[31%] pb-[5%] px-[5%] h-full flex items-start justify-center">
            <div class="content text-center text-white">
              <div class="flex justify-center gap-[40px]">
                  <div>
                      <h1 class="lg:text-[3.4rem] text-[1.5rem] leading-normal text-[rgba(255,255,255,0.9)]" data-aos="fade-in">Expert.</h1>
                      <p class="text-right text-[rgba(255,255,255,0.9)] lg:text-[22px] text-[18px] mb-5 lg:mt-[-9px] mt-[-1px]">Service</p>
                  </div>
                  <div>
                      <h1 class="lg:text-[3.4rem] text-[1.5rem] text-[rgba(255,255,255,0.9)] leading-normal " data-aos="fade-in">Honest.</h1>
                      <p class="text-right text-[rgba(255,255,255,0.9)] lg:text-[22px] text-[18px] mb-5 lg:mt-[-9px] mt-[-1px]">Team</p>
                  </div>
                  <div>
                      <h1 class="lg:text-[3.4rem] text-[rgba(255,255,255,0.9)] text-[1.5rem] leading-normal" data-aos="fade-in">Real.</h1>
                      <p class="text-right text-[rgba(255,255,255,0.9)] lg:text-[22px] text-[18px] lg:mt-[-9px] mt-[-1px]">Deal</p>
                  </div>
              </div>    
            </div>
            <div class="slider absolute bottom-[0] max-w-full overflow-hidden mx-[12%] py-5" data-aos="zoom-in">
    	 		    <div class="logoSlider">
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/azizi.png" alt="" class="brightness-0 invert">
                        </div>                                                            
                        bhdb.txt                                                             
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/damac.png" alt="" class="brightness-0 invert">
                        </div>                                                            
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/danube.png" alt="" class="brightness-0 invert">
                        </div>                                                           
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/deyaar.png" alt="" class="brightness-0 invert">
                        </div>                                                           
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/emaar.png" alt="" class="brightness-0 invert">
                        </div>                                                            
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/hoe.png" alt="" class="brightness-0 invert">
                        </div>                                                              
                        <!--<div class="lg:px-[55px] px-[20px]">-->
                        <!--   <img src="{{ asset('public/frontend/img/') }}/hyde-logo.png" alt="" class="brightness-0 invert">-->
                        <!--</div>                                                        -->
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/meraas.png" alt="" class="brightness-0 invert">
                        </div>                                                           
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/meydan.png" alt="" class="brightness-0 invert">
                        </div>                                                           
                        nakheel.jpg                                                          
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/sobha.png" alt="" class="brightness-0 invert">
                        </div>                                                            
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/Society-House.png" alt="" class="brightness-0 invert">
                        </div> 
                        
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/aldar.png" alt="" class="brightness-0 invert">
                        </div> 
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/ellington.png" alt="" class="brightness-0 invert">
                        </div> 
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/binghatii.png" alt="" class="brightness-0 invert">
                        </div> 
                        <div class="lg:px-[55px] px-[20px]">
                           <img src="{{ asset('public/frontend/img/') }}/Majid.png" alt="" class="brightness-0 invert">
                        </div> 
                      
                      </div>
        	 </div>
          </div>
        </div>

	 	<div class="projects pt-12">
	 		<div class="content text-center px-[8%] mb-[8%]">
	 			<h2 class="lg:text-[36px] text-[22px] text-white font-bold leading-normal mb-3" data-aos="fade-up">Streamline Your Investment Journey and Unlock Global<br> Opportunities</h2>
		 		<p class="lg:text-[16px] text-[14px] text-white font-light leading-normal" data-aos="fade-up">Seamlessly access and compare property investments with Property Truck’s data-<br>driven tools and dedicated support, all in one platform.</p>
		 		<a href="#" class="mainBtn">
		 		    <button class="btn2 mt-12 px-10 py-3 relative border border-white uppercase font-semibold tracking-wider leading-none overflow-hidden rounded-[0.25rem] BtnHover" type="button">
                      <span class="absolute inset-0 bg-white text-[#000]"></span>
                          <span class="absolute inset-0 flex justify-center items-center font-bold text-[#fff] whiteTexts"> 
                            Explore Projects
                          </span>
                      Explore Projects
                    </button>
		 		</a>
		 		<!--<a href="#" class="btnHover text-sm sm:txet-sm md:txet-md lg:text-lg text-white font-bold px-4 py-2 rounded-lg bg-[image:linear-gradient(90deg,_#46a29f,_#6083b4)] border-2 border-[#46a29f] inline-block mt-[4%] hover:bg-[#00da9f] hover:bg-none transition-all duration-500 ease-linear" data-aos="fade-up">Explore Projects</a>-->
	 		</div>
	 		
            @if($projects->count())
            <div class="ProjectsliderMain mx-[10%]">
	 			<div class="projectSlider">
                    @foreach($projects as $project)
		 			<div class="overflow-hidden rounded-lg slide">
                    	<div class="project w-full md:w-[38%] px-8 py-10">
                    		<h2 class="text-md sm:text-md md:text-lg lg:text-3xl 2xl:text-4xl text-[#08254c] font-bold leading-normal mb-0 flex justify-between items-center" data-aos="zoom-in">
                    			{{ $project->title }}
                    			<!-- <img src="https://cdn.prod.website-files.com/6736760549abb9514e976ad5/6739887343e8f2d91705d805_Group%20248.png" alt="" class="w-[32px]"> -->
                    		</h2>
                    		<div class="flex items-center gap-2 mb-8" data-aos="zoom-in">
                    			<img src="https://cdn.prod.website-files.com/6736760549abb9514e976ad5/67398873fc5680d970baf6d2_carbon_location.svg" alt="">
                    			<span class="text-[#827f7f] text-sm sm:text-sm md:text-md lg:text-md 2xl:text-lg">{{ $project->location }}</span>
                    		</div>
                    		<div class="price flex items-center gap-[3rem] mb-8">
                    			<div data-aos="fade-up">
                    				<span class="font-bold text-[#000] text-md sm:text-md md:text-lg lg:text-lg 2xl:text-xl block leading-none">AED {{ number_format($project->price) }}</span>
                    				<span class="font-light text-[#827f7f] text-sm sm:text-sm md:text-sm lg:text-sm 2xl:text-lg block">start price from</span>
                    			</div>
                    			<div data-aos="fade-up">
                    				<span class="font-bold text-[#000] text-md sm:text-md md:text-lg lg:text-lg 2xl:text-xl block leading-none">{{ $project->completionDate }}</span>
                    				<span class="font-light text-[#827f7f] text-sm sm:text-sm md:text-sm lg:text-sm 2xl:text-lg block">completion date</span>
                    			</div>
                    		</div>
                    		<div class="flex items-center justify-between mb-5" data-aos="fade-up">
                    			<div class="flex items-center gap-2">
                    				<img src="https://cdn.prod.website-files.com/6736760549abb9514e976ad5/67398873c37634f53faab025_bx_area.svg" alt="" class="w-[24px]">
                    				<span class="text-sm sm:text-sm md:text-md lg:text-lg 2xl:text-xl font-bold text-[#08254C]">
                    					{{ $project->area }} sqft
                    				</span>
                    			</div>
                    		</div>
                    		<div class="flex items-center gap-2 mb-5" data-aos="fade-up">
                    			<img src="https://cdn.prod.website-files.com/6736760549abb9514e976ad5/67398cf8d98f28ed5aa27c49_uil_arrow-growth.svg" alt="" class="w-[24px]">
                    			<span class="text-sm sm:text-sm md:text-md lg:text-lg 2xl:text-xl font-bold text-[#08254C]">{{ $project->yieldRatio }}</span>
                    		</div>
                    		<div class="flex items-center gap-2 mb-5" data-aos="fade-up">
                    			<img src="https://cdn.prod.website-files.com/6736760549abb9514e976ad5/67398cf5022685bac390505c_majesticons_home-line.svg" alt="" class="w-[24px]">
                    			<span class="text-sm sm:text-sm md:text-md lg:text-lg 2xl:text-xl font-bold text-[#08254C]">{{ $project->propertyType }}</span>
                    		</div>
                 <!--   		   <a href="#" class="mainBtn">-->
            		 		<!--    <button class="btn2 mt-12 px-10 py-3 relative border border-white uppercase font-semibold tracking-wider leading-none overflow-hidden rounded-[0.25rem] BtnHover" type="button">-->
                 <!--                 <span class="absolute inset-0 bg-white text-[#000]"></span>-->
                 <!--                     <span class="absolute inset-0 flex justify-center items-center font-bold text-[var(--marineBlue)] whiteTexts"> -->
                 <!--                       See More-->
                 <!--                     </span>-->
                 <!--                 See More-->
                 <!--               </button>-->
            		 		<!--</a>-->
                    		<a target="_blank" href="{{ route('projectDetailPage', $project->slug) }}" class="text-sm sm:txet-sm md:txet-md lg:text-lg 2xl:text-xl text-white font-bold px-10 py-2 rounded-lg bg-[#082449] border-2 border-[#00da9f]] inline-block mt-[4%] hover:bg-[#00da9f] hover:bg-none transition-all duration-500 ease-linear" data-aos="fade-up">SEE MORE</a>
                    	</div>
                    	<img src="{{ getImg($project->homeBanner) }}" alt="" class="w-full md:w-[62%] max-h-[550px]">
                    </div>
                    @endforeach
			 	</div>
	 		</div>
            @endif

	 		<div class="py-10 lg:mt-20 mt-10 px-[10%]">
              <h2 class="lg:text-[36px] text-[22px] text-white font-bold leading-normal mb-10 text-center" data-aos="zoom-in">Why Invest in Dubai?</h2>
            
            <div class="mobile-logo-slider grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-8 max-w-6xl mx-auto p-6 border rounded-xl shadow-lg" style="border-color: #fff;">
               <!-- CARD ITEM -->
               <div class="flex flex-col items-center text-center space-y-3" data-aos="fade-up">
                 <img src="{{ asset('public/frontend/img/') }}/dubai1.png" alt="Foreign Ownership" class="w-12 h-12" />
                 <h2 class="text-white lg:text-[16px] text-[14px] mb-4" data-aos="fade-up">Foreign Ownership</h2>
               </div>
            
               <!-- CARD ITEM -->
               <div class="flex flex-col items-center text-center space-y-3" data-aos="fade-up">
                 <img src="{{ asset('public/frontend/img/') }}/dubai2.png" alt="City of Innovation" class="w-12 h-12" />
                 <h2 class="text-white lg:text-[16px] text-[14px] mb-4" data-aos="fade-up">City of Innovation</h2>
               </div>
            
               <!-- CARD ITEM -->
               <div class="flex flex-col items-center text-center space-y-3" data-aos="fade-up">
                 <img src="{{ asset('public/frontend/img/') }}/dubai3.png" alt="Ease of Business Setup" class="w-12 h-12" />
                 <h2 class="text-white lg:text-[16px] text-[14px] mb-4" data-aos="fade-up">Ease of Business Setup</h2>
               </div>
            
               <!-- CARD ITEM -->
               <div class="flex flex-col items-center text-center space-y-3" data-aos="fade-up">
                 <img src="{{ asset('public/frontend/img/') }}/dubai4.png" alt="Stable Currency" class="w-12 h-12" />
                 <h2 class="text-white lg:text-[16px] text-[14px] mb-4" data-aos="fade-up">Stable Currency</h2>
               </div>
               
               <!-- CARD ITEM -->
               <div class="flex flex-col items-center text-center space-y-3" data-aos="fade-up">
                 <img src="{{ asset('public/frontend/img/') }}/dubai7.png" alt="Foreign Ownership" class="w-12 h-12" />
                 <h2 class="text-white lg:text-[16px] text-[14px] mb-4" data-aos="fade-up">High Liquid Property</h2>
               </div>
            
               <!-- CARD ITEM -->
               <div class="flex flex-col items-center text-center space-y-3" data-aos="fade-up">
                 <img src="{{ asset('public/frontend/img/') }}/dubai6.png" alt="City of Innovation" class="w-12 h-12" />
                 <h2 class="text-white lg:text-[16px] text-[14px] mb-4" data-aos="fade-up">Flexible Financing Options</h2>
               </div>
            
               <!-- CARD ITEM -->
               <div class="flex flex-col items-center text-center space-y-3" data-aos="fade-up">
                 <img src="{{ asset('public/frontend/img/') }}/dubai5.png" alt="Ease of Business Setup" class="w-12 h-12" />
                 <h2 class="text-white lg:text-[16px] text-[14px] mb-4" data-aos="fade-up">High Capital Appreciation</h2>
               </div>
            
               <!-- CARD ITEM -->
               <div class="flex flex-col items-center text-center space-y-3" data-aos="fade-up">
                 <img src="{{ asset('public/frontend/img/') }}/dubai8.png" alt="Stable Currency" class="w-12 h-12" />
                 <h2 class="text-white lg:text-[16px] text-[14px] mb-4" data-aos="fade-up">Sustainable Plan</h2>
               </div>
               
               <!-- CARD ITEM -->
               <div class="flex flex-col items-center text-center space-y-3" data-aos="fade-up">
                 <img src="{{ asset('public/frontend/img/') }}/dubai9.png" alt="Foreign Ownership" class="w-12 h-12" />
                 <h2 class="text-white lg:text-[16px] text-[14px] mb-4" data-aos="fade-up">Top 10 Safest City</h2>
               </div>
            
               <!-- CARD ITEM -->
               <div class="flex flex-col items-center text-center space-y-3" data-aos="fade-up">
                 <img src="{{ asset('public/frontend/img/') }}/dubai10.png" alt="City of Innovation" class="w-12 h-12" />
                 <h2 class="text-white lg:text-[16px] text-[14px] mb-4" data-aos="fade-up">Golden Visa Investor</h2>
               </div>
            
               <!-- CARD ITEM -->
               <div class="flex flex-col items-center text-center space-y-3" data-aos="fade-up">
                 <img src="{{ asset('public/frontend/img/') }}/dubai11.png" alt="Ease of Business Setup" class="w-12 h-12" />
                 <h2 class="text-white lg:text-[16px] text-[14px] mb-4" data-aos="fade-up">World-Class Infrastructure</h2>
               </div>
            
               <!-- CARD ITEM -->
               <div class="flex flex-col items-center text-center space-y-3" data-aos="fade-up">
                 <img src="{{ asset('public/frontend/img/') }}/dubai12.png" alt="Stable Currency" class="w-12 h-12" />
                 <h2 class="text-white lg:text-[16px] text-[14px] mb-4" data-aos="fade-up">Zero Income Tax</h2>
               </div>
            
               <!-- Add more cards similarly... -->
             </div>
              
            </div>

            @if($blogs->count())
	 		<div class="explore lg:py-20 py-10">
	 			<div class="content px-[10%]">
	 				<h2 class="lg:text-[36px] text-[22px] text-white font-bold leading-normal mb-5" data-aos="zoom-in">Explore our Insights</h2>
	 				<div class="exploreSlider">
                        @foreach($blogs as $blog)
                    	<a href="{{ route('blogDetailPage', $blog->slug) }}">
                             <div class="bg-white border border-[#ccc] p-5 rounded-[8px]">
                                <div class="img relative mb-3">
                                    <img src="{{ getImg($blog->thumbnail) }}" alt="" class="w-full relative max-h-[150px] 2xl:max-h-[200px]">
                                    <span class="absolute top-[16px] left-[16px] text-sm 2xl:text-md px-5 py-[2px] rounded-md bg-[#51505080] text-white" data-aos="zoom-in">{{ ucwords($blog->categoryTitle) }}</span>
                                </div>
                                <div class="flex items-center justify-between" data-aos="zoom-in">
                                    <span class="text-sm sm:text-sm md:text-sm lg:text-sm 2xl:text-md text-[#827f7f] font-light">January 19, 2025</span>
                                    <span class="text-sm sm:text-sm md:text-sm lg:text-sm 2xl:text-md text-[#827f7f] font-light">{{ ucwords($blog->author) }}</span>
                                </div>
                                <h2 class="text-md sm:text-md md:text-lg lg:text-lg 2xl:text-xl text-[#08254c] font-bold leading-normal mb-3 mt-5" data-aos="zoom-in">{{ $blog->title }}</h2>
                                <p class="text-[#827f7f] text-sm sm:text-sm md:text-md lg:text-md 2xl:text-lg font-light" data-aos="zoom-in">{{ $blog->shortDescription }}</p>
                            </div>   
                        </a>
                        @endforeach
                    </div>
	 			</div>
	 		</div>
            @endif

	 		<div class="px-[10%] bg-[url('{{ asset('public/frontend/img/') }}/bg-home.png')] homeFormSec z-[999] relative bg-cover bg-no-repeat bg-center lg:py-20 py-10">
	 			<div class="formArea flex flex-wrap gap-y-10 justify-between items-center">
	 				<div class="content w-full md:w-[30%]">
	 					<h2 class="text-lg sm:text-lg md:text-xl lg:text-2xl 2xl:text-3xl text-white font-bold leading-normal">Looking to advertise a<br> property? We can help.</h2>
	 				</div>
	 				<form id="contactForm" action="{{ route('contactForm') }}" class="form flex flex-wrap justify-between gap-y-5 w-full md:w-[65%]">
	 					<div class="w-full md:w-[31%]">
	 						<input name="name" type="text" placeholder="Enter Full Name" class="bg-white px-4 lg:text-[16px] text-[14px] text-md py-2 rounded-lg w-full">
                            <span class="error nameErr"></span>
	 					</div>
	 					<div class="w-full md:w-[31%]">
	 						<input name="email" type="email" placeholder="Enter Full Email" class="bg-white px-4 lg:text-[16px] text-[14px] py-2 text-md rounded-lg w-full">
                            <span class="error emailErr"></span>
	 					</div>
	 					<div class="w-full md:w-[31%]">
	 						<input name="phone" type="phone" placeholder="Phone Number" class="bg-white px-4 lg:text-[16px] text-[14px] py-2 rounded-lg text-md w-full">
                            <span class="error phoneErr"></span>
	 					</div>
	 					<div class="w-full">
	 						<textarea name="message" id="" placeholder="What are you looking for?" class="bg-white px-4 lg:text-[16px] text-[14px] py-2 text-md rounded-lg w-full min-h-[100px]"></textarea>
                            <span class="error messageErr"></span>
	 					</div>
                        <input type="hidden" name="page" value="{{ $page }}">
	 					<button id="contactFormBtn" type="submit" class="btn2 mt-2 px-10 py-3 relative border border-white uppercase font-semibold tracking-wider leading-none overflow-hidden rounded-[0.25rem] BtnHover" type="button">
                          <span class="absolute inset-0 bg-white text-[#000]"></span>
                              <span class="absolute inset-0 flex justify-center items-center font-bold text-[#fff] whiteTexts"> 
                                Submit
                              </span>
                          Submit
                        </button>
	 					<!--<button class="text-sm sm:txet-sm md:txet-md lg:text-md 2xl:text-lg text-white font-bold px-10 py-2 rounded-lg bg-[#08254c] border-2 border-[#08254C] inline-block hover:bg-[transparent] hover:bg-none hover:border-[#ffffff] transition-all duration-500 ease-linear">Submit</button>-->
	 					<span class="text-sm sm:text-sm md:text-sm lg:text-sm 2xl:text-md text-white block w-full">I confirm that I have read and accept the Privacy Policy and Personal Data Processing Guidelines.</span>
	 				</form>
	 			</div>
	 		</div>


@endsection