<style type="text/css">
  .MainPopUpDiv{
    height: 500px;
    overflow-x: hidden;
  }

  .error {
    color: red;
    font-size: 12px;
  }
</style>
<!--popup model-->
<div class="enquiry-popup-modal popup-modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-9 hidden">
    <div class="bg-white MainPopUpDiv w-full max-w-md mx-4 rounded-lg shadow-lg p-6 relative">
      <!-- Close Button -->
      <button class="close-popup cursor-pointer absolute top-2 right-2 text-[46px] text-[var(--marineBlue] lg:top-[-10px] top-[-20px]"
      >&times;</button>
  
      <h2 id="formHeading" class="text-2xl font-semibold mb-4 text-center">Inquire About this Ad</h2>
      <div class="space-y-4">
         <div id="popupOverlay" class="popup-overlay flex">
            <div class="popup-content w-full">
                <!-- <span class="close-btn text-gray-500 text-lg font-bold">&times;</span> -->
                <!-- <h2 class="text-lg font-semibold mb-4 text-center">Inquire About this Ad</h2> -->
                <h2 class="text-md font-semibold mb-4">Message</h2>
                <form id="propertyEnquiryForm" action="{{ route('enquiryForm') }}" method="post">
                    <div class="border border-gray-300 rounded p-3">
                        <textarea class="message w-full h-full resize-none focus:outline-none" name="message" placeholder="message" style="height: 138px; overflow: hidden;" class="focus:outline-none">{{ $message ?? null }}</textarea>
                        <span class="messageErr error"></span>
                    </div>
                    <div class="mb-4 mt-4">
                        <input name="name" type="text" placeholder="Name*" class="name w-full focus:outline-none focus-visible:outline-none border border-gray-300 rounded p-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ isUserLoggedIn('name') }}">
                        <span class="nameErr error"></span>
                    </div>
                    <div class="mb-4">
                        <input name="email" type="text" placeholder="Email*" class="email w-full focus:outline-none focus-visible:outline-none border border-gray-300 rounded p-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ isUserLoggedIn('email') }}">
                        <span class="emailErr error"></span>
                    </div>
                    <div class="mb-4">
                        <input name="phone" type="text" placeholder="Phone*" class="phone w-full focus:outline-none focus-visible:outline-none border border-gray-300 rounded p-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ isUserLoggedIn('phone') }}">
                        <span class="phoneErr error"></span>
                    </div>

                    <input class="page" type="hidden" name="page" value="{{ $page }}">
                    <input class="enquiryType" type="hidden" name="enquiryType" value="{{ $enquiryType }}">
                    <input class="id" type="hidden" name="id" value="{{ $id }}">

                    <button id="propertyEnquiryFormBtn" type="submit" class="w-full bg-gray-200 text-gray-700 py-2 rounded hover:bg-gray-300 font-[500]">Inquire Now</button>
                </form>
                <p class="text-sm text-gray-500 mt-2 text-center">By clicking on 'Inquire Now', I agree to the Dubizzle</p>
                <p class="text-center"><a href="#" class="text-blue-500 underline text-xs">TERMS & CONDITIONS</a> and <a href="#" class="text-blue-500 underline text-xs">PRIVACY POLICY</a></p>
            </div>
        </div>
      </div>
      
    </div>
</div>

<script type="text/javascript">
  function openEnquiryPopup(type) {
    const modal = document.querySelector('.enquiry-popup-modal');

    if (type == 'email') {
      $("#formHeading").html('Inquire About this Ad')
    } else {
      $("#formHeading").html('Request a Callback')
    }

    modal.classList.remove('hidden');
  }
</script>