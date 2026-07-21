@extends('vwFrontMaster')

@section('content')

<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<style>
:root {
  --marineBlue: hsl(213, 96%, 18%);
} 

.d-none {
    display: none !important;
}

.table-responsive{
    overflow-x: auto;
}
.page-item .page-link{
    display: flex
;
    justify-content: center;
    align-items: center;
    border-radius: .475rem;
    height: 2.5rem;
    min-width: 2.5rem;
    font-weight: 500;
    font-size: 1.075rem;
    color: #fff;
}
.menu.menu-rounded{
    display:flex;
    align-items: center;
    gap: 20px;
}
.menu.menu-rounded svg{
    width: 20px;
    height: 20px;
}

.text-danger {
	color: red;
	font-size: 12px;
}
</style>

      <!--banner-->
      <div class="propertyTruckBanner relative lg:h-[420px] h-[250px]">
          <img src="{{ asset('public/frontend/img/') }}/aboutBannerImg.jpeg" class="w-full h-[100%] object-cover object-center">
          <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(270deg,_#08254c,_#0b0c10)] opacity-40 z-10"></div>
          <div class="aboutUsBannerContentr absolute z-[99] top-[0] left-[0] w-full h-full">
              <div class="flex justify-start items-center px-[10%] w-full h-full">
                  <h2 class="text-white lg:text-[40px] text-[32px] text-center w-full">Account Settings</h2>
              </div>
          </div>
          <div class="bg-white cursor-pointer open-popup w-[auto] px-4 lg:py-3 py-2 absolute rounded-[12px_0_0_0] z-[99] bottom-[0] right-[0]">
               <a class="relative">
                  <div>
                      <div class="flex items-center gap-[15px]">
                        <div>
                          <p class="lg:text-[22px] text-[18px]">Need Help</p>
                        </div>
                        <div class="w-[35px] h-[35px] flex justify-center items-center bg-[#000] rounded-[100%] text-[#fff]">
                          <svg viewBox="0 0 24 24" focusable="false" class="w-[20px] transform rotate-45 chakra-icon">
                            <path fill="currentColor" d="M4 12l1.41 1.41L11 7.83V20h2V7.83l5.58 5.59L20 12l-8-8-8 8z"></path>
                          </svg>
                        </div>
                      </div>
                    </div>
               </a>
          </div>
      </div>
      
      <!--popup model-->
     <div class="popup-modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-999999999 hidden">
      <div class="bg-white w-full max-w-md mx-4 rounded-lg shadow-lg p-6 relative">
        <!-- Close Button -->
        <button
          class="close-popup cursor-pointer absolute top-2 right-2 text-[46px] text-[var(--marineBlue] lg:top-[-10px] top-[-20px]"
        >
          &times;
        </button>
    
        	<h2 class="text-2xl font-semibold mb-4 text-center">Please fill your personal details</h2>
	        <form class="space-y-4">
	          <div>
		        <label class="block lg:text-[16px] text-[15px] font-medium text-gray-700 mb-3">Name</label>
		        <input
		          type="text"
		          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none"
		          placeholder="Your Name"
		        />
		      </div>
		        <button
		        type="submit"
		        class="bg-[var(--marineBlue)] uppercase mt-5 text-white px-4 py-2 rounded w-full"
		      >
		        Send Message
		      </button>
	    	</form>
      	</div>
    </div>

    <!--multitab sec-->
    <div class="formParentWrapper grid grid-cols-[20% auto] gap-[34px]" data-step="1" style="padding:0 10%">
        <div class="card card-flush">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="kt_list_widget_10_tab_1">
                    <div class="card-header pt-8 flex justify-between items-center mb-12"></div>

                    <div class="card-body mb-12">
                    	 <div class="bg-white rounded-lg border border-[#f1f1f2] p-6 w-full">
					        <h2 class="text-lg font-semibold text-gray-800 pb-6 mb-6 border-b border-[#f1f1f2]">Profile Details</h2>
					        <form id="kt_account_profile_details_form" class="form" action="{{ route('userProfileUpdate') }}">
						        <div class="space-y-4 grid lg:grid-cols-[1fr_1fr_1fr] grid-cols-[1fr] gap-5">
						            <div>
						                <label class="block text-sm font-[600] text-[#4b5675] mb-3">Full Name <span class="text-red-500">*</span></label>
						                <input name="name" type="text" value="{{ $user->name }}" class="w-full px-4 py-3 border border-[#f9f9f9] bg-[#f9f9f9] text-sm font-[600] text-[#4b5675] rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
						                <span id="nameErr" class="text-danger"></span>
						            </div>
						            <div>
						                <label class="block text-sm font-[600] text-[#4b5675] mb-3">Email</label>
						                <input disabled type="email" value="{{ $user->email }}" class="w-full px-4 py-3 border border-[#f9f9f9] bg-[#f9f9f9] text-sm font-[600] text-[#4b5675] rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
						                <span id="emailErr" class="text-danger"></span>
						            </div>
						            <div>
						                <label class="block text-sm font-[600] text-[#4b5675] mb-3">Phone Number</label>
						                <input name="phoneNumber" type="text" value="{{ $user->phone }}" class="w-full px-4 py-3 border border-[#f9f9f9] bg-[#f9f9f9] text-sm font-[600] text-[#4b5675] rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
						                <span id="phoneNumberErr" class="text-danger"></span>
						            </div>
						        </div>
						        <button id="kt_account_profile_details_submit" type="submit" class="mt-6 w-full sm:w-auto sm:ml-auto sm:block bg-[#3E97FF] font-[600] text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Save Changes</button>
					    	</form>
					    </div>
                    </div>

                    <!-- sign in method design -->
                    <div class="card-body mb-12">
                    	 <div class="bg-white rounded-lg border border-[#f1f1f2] p-6 w-full">
					        <h2 class="text-lg font-semibold text-gray-800 pb-6 mb-6 border-b border-[#f1f1f2]">Sign-in Method</h2>
					        <form id="kt_signin_change_email" class="form" action="{{ route('userProfileEmailUpdate') }}">
						        <div class="space-y-4 grid grid-cols-[1fr] gap-5">
						            <div>
						                <label class="block text-sm font-[600] text-[#4b5675] mb-3">
						                    Enter New Email Address <span class="text-red-500">*</span>
						                </label>
						                <input 
						                	name="emailAddress" 
						                	value="" 
						                    type="text" 
						                    value="" 
						                    class="w-full px-4 py-3 border border-[#f9f9f9] bg-[#f9f9f9] text-sm font-[600] text-[#4b5675] rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
						                >
						                <span id="emailAddressErr" class="text-danger"></span>
						            </div>
						            <div>
						                <label class="block text-sm font-[600] text-[#4b5675] mb-3">
						                    Confirm Password
						                </label>
						                <input 
						                	name="confirmEmailPassword" 
						                    type="Password" 
						                    value="" 
						                    class="w-full px-4 py-3 border border-[#f9f9f9] bg-[#f9f9f9] text-sm font-[600] text-[#4b5675] rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
						                >
						                <span id="confirmEmailPasswordErr" class="text-danger"></span>
						            </div>
						        </div>
						       	<div class="flex items-center gap-2">
						       		<button id="kt_signin_email_button" type="submit" class="mt-6 sm:block ml-auto bg-[#3E97FF] font-[600] text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Update Email</button>
						       	</div>
						    </form>
					    </div>
                    </div>

                    <!-- update password -->
                    <div class="card-body mb-12">
                    	 <div class="bg-white rounded-lg border border-[#f1f1f2] p-6 w-full">
					        <h2 class="text-lg font-semibold text-gray-800 pb-6 mb-6 border-b border-[#f1f1f2]">Change Password</h2>
					        <form id="kt_signin_change_password" class="form" action="{{ route('userProfilePasswordUpdate') }}">
						        <div class="space-y-4 grid lg:grid-cols-[1fr_1fr_1fr] grid-cols-[1fr] gap-5">
						            <div>
						                <label class="block text-sm font-[600] text-[#4b5675] mb-3">
						                    Current Password <span class="text-red-500">*</span>
						                </label>
						                <input 
						                	id="currentPassword" 
						                	name="currentPassword" 
						                    type="password" 
						                    value="" 
						                    class="w-full px-4 py-3 border border-[#f9f9f9] bg-[#f9f9f9] text-sm font-[600] text-[#4b5675] rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
						                >
						                <span id="currentPasswordErr" class="text-danger"></span>
						            </div>
						            <div>
						                <label class="block text-sm font-[600] text-[#4b5675] mb-3">
						                    New Password
						                </label>
						                <input 
						                	id="newPassword" 
						                	name="newPassword" 
						                    type="password" 
						                    value="" 
						                    class="w-full px-4 py-3 border border-[#f9f9f9] bg-[#f9f9f9] text-sm font-[600] text-[#4b5675] rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
						                    <span id="newPasswordErr" class="text-danger"></span>
						            </div>
						            <div>
						                <label class="block text-sm font-[600] text-[#4b5675] mb-3">
						                    Confirm New Password
						                </label>
						                <input 
						                	id="confirmPassword"
						                	name="confirmPassword" 
						                    type="password" 
						                    value="" 
						                    class="w-full px-4 py-3 border border-[#f9f9f9] bg-[#f9f9f9] text-sm font-[600] text-[#4b5675] rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
						                    <span id="confirmPasswordErr" class="text-danger"></span>
						            </div>
						        </div>
						        <div class="flex items-center gap-2">
						       	 <button id="kt_password_submit" class="mt-6 sm:block ml-auto bg-[#3E97FF] font-[600] text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Update Password</button>
						       	</div>
					   		</form>
					    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        dataUrl = '{{ route("getUserProperty") }}';        
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.all.min.js"></script>
    <script src="{{ asset('public/backend') }}/js/user/account-settings.js?v={{ env('ASSET_VERSION') }}"></script>

@endsection