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
        .similar-properties-slider .slick-slide{
            margin:0 10px;
        }
        .similar-properties-slider .slick-arrow{
            z-index:999;
            cursor:pointer;
        }
        .listingSliderdetail .slick-dots{
          bottom:10px!important;
          z-index:999!important;
      }
     .listingSliderdetail .slick-dots li button{
          width:6px!important;
          height:6px!important;
          background:#fff;
          border-radius:100%;
      }
      .listingSliderdetail .slick-dots li{
          margin:0;
      }
     .listingSliderdetail .slick-dots li.slick-active button{
          background:#000!important;
      }
      .sticky-active {
            position: fixed;
            top: 0;
            left: 50%;
            width: 96%;
            z-index: 99999999;
            justify-content: center;
            transform: translate(-50%);
        }
        .sticky-active .stcikyWhatsapp{
            display:block;
        }
        .headerBg .headerRelative{
            display:none;
        }
        #contact-section {
          transition: all 0.3s ease-in-out;
        }

        /*gallery sec css*/
        .popup-content img{
        width: 450px;
        height: 500px;
        object-fit: cover;
        object-position: center;
      }
      .popup-content iframe{
        width: 450px;
        height: 350px;
        object-fit: cover;
        object-position: center;
      }
      .remaining-count {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background-color: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 14px;
      }
      .GalleryGridSec{
        grid-template-columns: 67% 33%;
      }
      .GalleryGridSec .gallery-item:nth-child(1){
        grid-row: 1/3;
        height: 500px;
      }
      .GalleryGridSec .gallery-item:nth-child(1) img{
        border-radius: 20px 0 0 20px;
      }
      .GalleryGridSec .gallery-item:nth-child(2) img{
        border-radius: 0 20px 0 0;
      }
      .GalleryGridSec .gallery-item:nth-child(3) img{
        border-radius: 0 0 20px 0;
      }
      .GalleryGridSec .gallery-item{
        height: 245px;
      }
      
      @media (max-width:768px){
        .GalleryGridSec{
          grid-template-columns: 1fr;
        }
        .GalleryGridSec .gallery-item:nth-child(1){
          height: 225px;
        }
        .GalleryGridSec .gallery-item{
          height: 225px;
        }
        .popup-content img{
          width: 80%;
          height: 300px;
        }
        .popup-content iframe{
           width: 100%;
           height: 300px;
        }
      }
    </style>
      <!--banner-->
      <div class="propertyTruckBanner relative lg:h-[420px] h-[250px]">
          <img src="{{ asset('public/frontend/img/') }}/aboutBanner.jpg" class="w-full h-[100%] object-cover object-center">
          <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(270deg,_#08254c,_#0b0c10)] opacity-40 z-10"></div>
          <div class="aboutUsBannerContentr absolute z-[99] top-[0] left-[0] w-full h-full">
              <div class="flex justify-start items-center px-[10%] w-full h-full">
                  <h2 class="text-white lg:text-[40px] text-[32px] text-center w-full">Property Details</h2>
              </div>
          </div>
      </div>

      @include('frontend.components.enquiry-popup')
      
      <!-- grid sec-->
       <!-- <div class="px-[10%] my-12">
          <div class="grid lg:grid-cols-3 grid-cols-2 grid-rows-2 gap-2 w-4/5 rounded-lg overflow-hidden w-[100%]">
            <div class="col-span-2 row-span-2">
              <img src="https://stg.codzio.com/property-truck/wp-content/themes/realEstate/assets/aboutBanner.jpg" alt="Image 1" class="w-full h-full object-cover lg:rounded-[20px_0_0_20px] rounded-[10px_0_0_10px]">
            </div>
            <div class="col-span-1 row-span-1">
              <img src="https://stg.codzio.com/property-truck/wp-content/themes/realEstate/assets/aboutBanner.jpg" alt="Image 2" class="w-full h-full object-cover lg:rounded-[0_20px_0_0] rounded-[0_10px_0_0]">
            </div>
            <div class="col-span-1 row-span-1">
              <img src="https://stg.codzio.com/property-truck/wp-content/themes/realEstate/assets/aboutBanner.jpg" alt="Image 3" class="w-full h-full object-cover lg:rounded-[0_0_20px_0] rounded-[0_0_10px_0]">
            </div>
          </div>
      </div>  -->
     
     <!-- gallery sec start -->
      <div class="GalleryGridSecMain my-6">
        <div class="container mx-auto p-4">
            <!-- Gallery Grid -->
            <div class="grid GalleryGridSec gap-2" id="gallery-grid">
                <!-- Items will be dynamically added here -->
            </div>
        </div>

        <!-- Popup Overlay -->
        <div class="popup-overlay hidden fixed z-99999 inset-0 bg-black bg-opacity-80 z-50 flex justify-center items-center">
            <div class="popup-content relative flex flex-col items-center">
                <div class="media-content flex justify-center items-center">
                    <!-- Image or video will be added here -->
                </div>
                <div class="flex items-center justify-center mt-4">
                    <span class="prev-btn text-white text-2xl cursor-pointer px-4">❮</span>
                    <span class="pagination text-white text-lg mx-4"></span>
                    <span class="next-btn text-white text-2xl cursor-pointer px-4">❯</span>
                </div>
            </div>
            <span class="close-btn absolute top-5 right-5 text-white text-4xl cursor-pointer p-2">×</span>
        </div>
      </div>

      <!-- gallery sec end -->

     <!--detail content sec-->
    <div class="detail-content-main grid lg:grid-cols-[68%_27%] grid-cols-1 lg:gap-[5%] gap-[0] px-[10%] lg:mb-0 mb-12">
        <div>
            <div class="bg-white">
                <div class="flex justify-between items-start">
                  <div>
                    <h2 class="text-2xl font-bold text-gray-800 lg:mb-0 mb-[20px]">AED {{ $property->price }}</h2>
                    <div class="flex items-center space-x-4 mt-2 lg:justify-auto justify-between">
                      @if($property->bedrooms)
                        <span class="flex items-center font-medium m-0"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bed_space.svg" width="16" height="16" alt="No of Beds" class="mr-3"> {{ $property->bedrooms }} beds</span>
                      @endif
                      
                      @if($property->bathrooms)
                        <span class="flex items-center font-medium m-0"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/bath.svg" width="16" height="16" alt="No of Bathrooms" class="mr-3"> {{ $property->bathrooms }} baths</span>
                      @endif

                      <span class="flex items-center font-medium m-0"><img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/size.svg" width="16" height="16" alt="Size Information" class="mr-3"> {{ $property->coveredArea }} sqft</span>
                    </div>
                    <p class="text-black mt-3 font-medium border-b border-solid border-black pb-[50px] flex items-center gap-[10px] text-[14px] lg:text-[16px]">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="w-[15px]"><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/>
                        </svg>
                        {{ $property->propertyLocation }}, {{ $property->city }}, {{ $property->state }}, {{ $property->country }}</p>
                  </div>
                </div>
                <h3 class="font-bold mt-4 pt-[45px] text-[24px]">{{ $property->title }}</h3>
                <div class="grid grid-cols-2 gap-4 mt-4 text-gray-700">
                  <div><span class="font-semibold">Type</span> {{ $property->propertyTypeCategory }} {{ $property->propertyTypeName }}</div>
                  <div><span class="font-semibold">Purpose</span> {{ ucwords($property->listingType) }}</div>

                  <div><span class="font-semibold">Occupancy</span> {{ ucwords($property->occupancyStatus) }}</div>
                  <div><span class="font-semibold">Total Size</span> {{ $property->totalSize }}</div>
                  <div><span class="font-semibold">Unit</span> {{ $property->unit }}</div>
                  <div><span class="font-semibold">Listed By</span> {{ ucwords($property->listedBy) }}</div>

                  <!-- <div><span class="font-semibold">Property Age</span> 5 Years</div> -->
                  <div><span class="font-semibold">Furnishing</span> {{ $property->isFurnished? 'Furnished':'Unfurnished' }}</div>
                  <div><span class="font-semibold">Updated</span> {{ date('d M Y', strtotime($property->updated_at)) }}</div>
                  <!-- <div><span class="font-semibold">Completion Status</span> Ready</div> -->
                </div>
                <p class="mt-4 text-gray-600 text-[14px] lg:text-[16px]">
                    {!! $property->description !!}
                </p>
              </div>
            @if($amenities->count())
            <section class="Amenities my-12">
                <h2 class="text-[24px] font-bold mb-12">Amenities</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 mobile-logo-slider">
                    @foreach($amenities as $amenity)
                    <div class="bg-[#F7F7F8] rounded-lg p-4 flex flex-col items-center justify-center text-center shadow-sm">
                        <!-- <span class="text-2xl mb-2">🍽️</span> -->
                        <img class="mb-2 w-[40px]" src="{{ getImg($amenity->image) }}" alt="{{ $amenity->title }}">
                        <p class="text-sm font-medium">{{ $amenity->title }}</p>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif
         </div>
        <div>
            <!--sticky sec start-->
             <div id="contact-section" class="bg-white shadow-2xl rounded-[17px] lg:p-5 p-3 flex space-x-4 mt-4">
                <button type="button" style="cursor: pointer;" onclick="openEnquiryPopup('email')" class="bg-[#3a88ef14] text-black px-4 py-2 rounded flex items-center">
                  <img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/mailOutline.svg" width="20px" height="20px" alt="Send an Email" class="mr-3">Email
                </button>
                <button type="button" style="cursor: pointer;" onclick="openEnquiryPopup('call')" class="bg-[#ffedea80] text-black px-4 py-2 rounded flex items-center">
                  <img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/phoneOutline.svg" width="20px" height="20px" alt="Call Now" class="mr-3">Call
                </button>
                <a target="_blank" href="{{ $whatsappUrl }}" class="bg-[#43bb3f1a] text-black px-4 py-2 rounded flex items-center">
                  <img src="https://static.dubizzle.com/frontend-web/static-resources/assets/images/whatsapp2.svg" width="20px" height="20px" alt="Chat on WhatsApp" class="mr-3"><span class="hidden stcikyWhatsapp">WhatsApp</span>
                </a>
              </div>
            <!--sticky sec end-->
        </div>
    </div>
    
    @if ($similarPropertyList->count())
    <div class="px-[10%] mb-5">
        <div class="flex justify-between items-center mb-4">
            <h2 class="font-bold mb-6 text-[24px]">Similar Properties</h2>
        </div>
        <div class="relative">
            <div class="similar-properties-slider">
                @foreach($similarPropertyList as $similarProperty)
                @php 
                    $propertyImages = getPropertyImages($similarProperty->id, 3);
                @endphp
                <a href="{{ route('propertyDetailPage', [$similarProperty->citySlug, $similarProperty->slug]) }}">
                    <div class="bg-white text-center">
                        <div class="listingSliderdetail">
                            @if($propertyImages->count())
                                @foreach($propertyImages as $propertyImage)
                                    <img src="{{ url('public/'.$propertyImage->path) }}" class="rounded-[11px] mb-[12px] w-full h-40 object-cover rounded-t-lg">
                                @endforeach
                            @endif
                        </div>
                       <!--  <button class="absolute top-2 right-2 bg-gray-200 rounded-full p-1">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        </button> -->
                        <div class="p-4">
                            <p class="font-bold text-[20px] text-left mb-[10px]">AED {{ $similarProperty->price }}</p>
                            <p class="text-black text-[14px] font-bold text-left mb-[14px]">
                                {{ \Illuminate\Support\Str::limit($similarProperty->title, 30) }}
                            </p>
                            <p class="text-xs text-gray-500 flex items-center text-[14px] gap-2">
                                <svg class="w-[14px] mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/></svg> {{ $similarProperty->propertyLocation }}, {{ $similarProperty->city }}</p>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif
    
    <!--amenities-->
    
    <script>

            $(document).ready(function() {
          // Define gallery items (you can add more here)
          // const galleryItems = [
          //     { type: 'image', src: 'https://stg.codzio.com/property-truck/wp-content/themes/realEstate/assets/aboutBanner.jpg', alt: 'Image 1' },
          //     { type: 'video', videoUrl: 'https://www.youtube.com/shorts/IPZULRyCqIw' },
          //     { type: 'image', src: 'https://stg.codzio.com/property-truck/wp-content/themes/realEstate/assets/aboutBanner.jpg', alt: 'Image 2' },
          //     { type: 'image', src: 'https://stg.codzio.com/property-truck/wp-content/themes/realEstate/assets/aboutBanner.jpg', alt: 'Image 3' },
          //     { type: 'image', src: 'https://stg.codzio.com/property-truck/wp-content/themes/realEstate/assets/aboutBanner.jpg', alt: 'Image 4' },
          //     { type: 'image', src: 'https://stg.codzio.com/property-truck/wp-content/themes/realEstate/assets/aboutBanner.jpg', alt: 'Image 4' },
          //     { type: 'video', videoUrl: 'https://www.youtube.com/shorts/IPZULRyCqIw' }
          // ];

          const galleryItems = {!! $galleryItems !!};

          let currentIndex = 0;
          const totalItems = galleryItems.length;

          // Render gallery grid (limit to 3 items)
          const maxGridItems = 3;
          const itemsToShow = Math.min(galleryItems.length, maxGridItems);
          const remainingItems = galleryItems.length > maxGridItems ? galleryItems.length - maxGridItems : 0;

          for (let i = 0; i < itemsToShow; i++) {
              const item = galleryItems[i];
              let itemHtml = '';

              if (item.type === 'video') {
                  let videoId = '';
                  if (item.videoUrl.includes('youtube.com/shorts/')) {
                      videoId = item.videoUrl.split('youtube.com/shorts/')[1].split('?')[0];
                  } else if (item.videoUrl.includes('youtube.com/watch?v=')) {
                      videoId = item.videoUrl.split('v=')[1].split('&')[0];
                  }
                  itemHtml = `
                      <div class="gallery-item cursor-pointer relative" data-type="video" FIND data-video-url="${item.videoUrl}" data-index="${i}">
                          <img src="https://img.youtube.com/vi/${videoId}/hqdefault.jpg" alt="Video Thumbnail" class="w-full h-full object-cover video-thumbnail">
                          ${i === maxGridItems - 1 && remainingItems > 0 ? `<span class="remaining-count">+${remainingItems} more</span>` : ''}
                      </div>`;
              } else {
                  itemHtml = `
                      <div class="gallery-item cursor-pointer relative" data-type="image" data-index="${i}">
                          <img src="${item.src}" alt="${item.alt}" class="w-full h-full object-cover">
                          ${i === maxGridItems - 1 && remainingItems > 0 ? `<span class="remaining-count">+${remainingItems} more</span>` : ''}
                      </div>`;
              }
              $('#gallery-grid').append(itemHtml);
          }

          const items = $('.gallery-item');

          // Open popup on click
          items.on('click', function() {
              const clickedIndex = parseInt($(this).data('index'));
              if (clickedIndex === maxGridItems - 1 && remainingItems > 0) {
                  currentIndex = maxGridItems; // Start slider from the 4th item
              } else {
                  currentIndex = clickedIndex;
              }
              showItem(currentIndex);
              $('.popup-overlay').removeClass('hidden').addClass('flex');
          });

          // Close popup
          $('.close-btn').on('click', function() {
              $('.popup-overlay').removeClass('flex').addClass('hidden');
              $('.media-content').empty();
              $('.pagination').text('');
          });

          // Navigate to previous item
          $('.prev-btn').on('click', function() {
              currentIndex = (currentIndex - 1 + totalItems) % totalItems;
              showItem(currentIndex);
          });

          // Navigate to next item
          $('.next-btn').on('click', function() {
              currentIndex = (currentIndex + 1) % totalItems;
              showItem(currentIndex);
          });

          // Function to display the current item in the popup
          function showItem(index) {
              const item = galleryItems[index];
              const isVideo = item.type === 'video';
              $('.media-content').empty();

              if (isVideo) {
                  let videoId = '';
                  if (item.videoUrl.includes('youtube.com/shorts/')) {
                      videoId = item.videoUrl.split('youtube.com/shorts/')[1].split('?')[0];
                  } else if (item.videoUrl.includes('youtube.com/watch?v=')) {
                      videoId = item.videoUrl.split('v=')[1].split('&')[0];
                  }
                  if (videoId) {
                      const iframe = $(`<iframe class="w-full h-full" src="https://www.youtube.com/embed/${videoId}?autoplay=1" frameborder="0" allowfullscreen></iframe>`);
                      $('.media-content').append(iframe);
                  }
              } else {
                  const img = $(`<img src="${item.src}" alt="${item.alt}" class="w-full h-full object-contain">`);
                  $('.media-content').append(img);
              }

              // Update pagination
              $('.pagination').text(`${index + 1}/${totalItems}`);
          }
      });


          document.addEventListener('DOMContentLoaded', () => {
          const contactSection = document.getElementById('contact-section');
          let lastScrollY = window.scrollY;
          const originalOffsetTop = contactSection.getBoundingClientRect().top + window.scrollY;
    
          // Function to toggle sticky behavior
          const toggleSticky = () => {
            const currentScrollY = window.scrollY;
            const sectionTop = contactSection.getBoundingClientRect().top;
    
            if (currentScrollY <= originalOffsetTop) {
              // Remove sticky class when scrolled back to or above original position
              contactSection.classList.remove('sticky-active');
            } else if (sectionTop <= 0) {
              // Add sticky class when section reaches top of viewport
              contactSection.classList.add('sticky-active');
            }
    
            lastScrollY = currentScrollY;
          };
    
          // Create an Intersection Observer to detect when section enters viewport
          const observer = new IntersectionObserver(
            (entries) => {
              entries.forEach((entry) => {
                if (entry.isIntersecting && window.scrollY >= originalOffsetTop) {
                  // Trigger sticky behavior when section is in viewport and scrolled past original position
                  toggleSticky();
                }
              });
            },
            {
              root: null, // Use the viewport as the root
              threshold: 0.1, // Trigger when 10% of the section is visible
            }
          );
    
          // Start observing the contact section
          observer.observe(contactSection);
    
          // Add scroll event listener to handle sticky behavior
          window.addEventListener('scroll', toggleSticky);
        });
    </script>

@endsection