@extends('vwFrontMaster')

@section('content')

<!--banner-->
  <div class="propertyTruckBanner relative lg:h-[420px] h-[250px]">
      <img src="{{ asset('public/frontend/img/') }}/aboutBannerImg.jpeg" class="w-full h-[100%] object-cover object-center">
      <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(270deg,_#08254c,_#0b0c10)] opacity-40 z-10"></div>
      <div class="aboutUsBannerContentr absolute z-[99] top-[0] left-[0] w-full h-full">
          <div class="flex justify-start items-center px-[10%] w-full h-full">
              <h2 class="text-white text-[40px] text-center w-full">Blogs</h2>
          </div>
      </div>
  </div>
  
  <!--blogs-->
  <div class="explore py-20">
   <div class="content px-[10%]">
      <div class="exploreSliders grid lg:grid-cols-3 grid-cols-1 gap-[20px]">
        @if($blogs->count())
            @foreach($blogs as $blog)
            <a href="{{ route('blogDetailPage', ['slug' => $blog->slug]) }}">
                <div class="bg-white border border-[#ccc] p-5">
                    <div class="img relative mb-3">
                        <img src="{{ getImg($blog->thumbnail) }}" alt="" class="w-full relative max-h-[150px] 2xl:max-h-[200px]">
                        <span class="absolute top-[16px] left-[16px] text-sm 2xl:text-md px-5 py-[2px] rounded-md bg-[#51505080] text-white" data-aos="zoom-in">{{ ucwords($blog->categoryTitle) }}</span>
                    </div>
                    <div class="flex items-center justify-between" data-aos="zoom-in">
                        <span class="text-sm sm:text-sm md:text-sm lg:text-sm 2xl:text-md text-[#827f7f] font-light">{{ date('M d, Y', strtotime($blog->created_at)) }}</span>
                        <span class="text-sm sm:text-sm md:text-sm lg:text-sm 2xl:text-md text-[#827f7f] font-light">{{ ucwords($blog->author) }}</span>
                    </div>
                    <h2 class="text-md sm:text-md md:text-lg lg:text-lg 2xl:text-xl text-[#08254c] font-bold leading-normal mb-3 mt-5" data-aos="zoom-in">{{ $blog->title }}</h2>
                    <p class="text-[#827f7f] text-sm sm:text-sm md:text-md lg:text-md 2xl:text-lg font-light" data-aos="zoom-in">{{ $blog->shortDescription }}</p>
                </div>
            </a>
            @endforeach
        @else
            <h1>There are no blogs</h1>
        @endif
    </div>
   </div>
</div>

@endsection