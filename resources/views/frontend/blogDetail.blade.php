@extends('vwFrontMaster')

@section('content')

<!--banner-->
  <div class="propertyTruckBanner relative lg:h-[420px] h-[250px]">
      <img src="{{ asset('public/frontend/img/') }}/aboutBannerImg.jpeg" class="w-full h-[100%] object-cover object-center">
      <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(270deg,_#08254c,_#0b0c10)] opacity-40 z-10"></div>
      <div class="aboutUsBannerContentr absolute z-[99] top-[0] left-[0] w-full h-full">
          <div class="flex justify-start items-center px-[10%] w-full h-full">
              <h2 class="text-white text-[40px] text-center w-full">Blog Details
          </div>
      </div>
  </div>
  
  <!--blogs-->
<div class="explore lg:pt-20 lg:pb-12 py-0 lg:mt-0 mt-12">
   <div class="content px-[10%]">
      <div class="exploreSliders grid lg:grid-cols-[65%_30%] grid-cols-1 lg:gap-[5%] gap-[0]">
          <div>
              <h2 class="lg:text-[26px] text-[24px] mb-5">{{ $blog->title }}</h2>

              {!! $blog->description !!}

              <!-- <p class="text-[18px] mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
              <h2 class="lg:text-[26px] text-[24px] mb-5">Discover the Future of Innovation with Our Powerful Solutions</h2>
              <p class="text-[18px] mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
              <h2 class="lg:text-[25px] text-[24px] mb-5">Discover the Future of Innovation with Our Powerful Solutions</h2>
              <p class="text-[18px] mb-5">Lorem ipsum dolor sit amet, consectetur adipiscing el it. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p> -->
          </div>

        @if($recentBlogs->count())
        <div class="blogDetailRightSec lg:mb-0 mb-12 lg:mt-0 mt-12">
            <h2 class="text-[25px] mb-5">Recent Blogs</h2>
            @foreach($recentBlogs as $recentBlog)
            <a href="{{ route('blogDetailPage', $recentBlog->slug) }}">
                <div class="bg-white mb-6 grid grid-cols-[29%_auto] gap-[28px] items-center">
                    <div class="img relative w-[auto] h-[108px]">
                        <img src="{{ getImg($recentBlog->thumbnail) }}" alt="" class="w-full relative h-full object-cover">
                    </div>
                    <div class="lg:ml-[10px] ml-[0px]">
                        <div class="flex items-center justify-between">
                            <span class="text-[12px] text-[#827f7f] font-light">{{ date('d F, Y', strtotime($recentBlog->created_at)) }}</span>
                        </div>
                        <div>
                            <h2 class="text-[17px] font-bold leading-normal mb-3 mt-2">{{ $recentBlog->title }}</h2>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        @endif
    </div>
   </div>
</div>

@endsection