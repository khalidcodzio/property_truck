@extends('vwFrontMaster')

@section('content')

<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.2/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.2/js/select2.min.js"></script>


<style>
    :root{
    /*--green-color:#46a29wf;*/
    --green-color:#00cc99;
}
.iti{
    width:100%;
}

/*form css*/
:root {
      --marineBlue: hsl(213, 96%, 18%);
      --glowColor: rgba(59, 130, 246, 0.5);
      --purplishBlue: hsl(243, 100%, 62%);
      --pastelBlue: hsl(228, 100%, 84%);
      --lightBlue: hsl(206, 94%, 87%);
      --strawberryRed: hsl(354, 84%, 57%);
      --coolGray: hsl(231, 11%, 70%);
      --lightGray: hsl(229, 24%, 87%);
      --magnolia: hsl(217, 100%, 97%);
      --alabaster: hsl(231, 100%, 99%);
      --white: hsl(0, 0%, 100%);
    }

    .formParentWrapper {
      display: grid;
      grid-template-columns:1fr;
      flex-direction: row;
      border-radius: 14px;
      padding: 12px;
      background-color: var(--white);
      margin-top: 20px;
      margin-bottom:20px;
    }

    .steps {
      display: flex;
      flex-wrap:wrap;
      gap: 24px;
      padding: 28px;
      border-radius: 12px;
      background:var(--marineBlue);
    }

    .step {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      align-items: center;
      display: flex;
      flex-direction: row;
      justify-content: center;
      border: 1px solid var(--white);
      color: white;
      font-size:24px;
    }

    .step.active {
      background-color: #fff;
      border: 1.875px solid #fff;
      color: var(--marineBlue);
    }

    .stepInfo {
      display: flex;
      flex-direction: row;
      align-items: center;
      gap: 20px;
    }

 
    .label {
      font-size: 20px;
      color: #fff;
      font-weight: 400;
    }

    .info {
      margin-top: 4px;
      color: var(--white);
      font-weight: 550;
      font-size: 12px;
      letter-spacing: 1px;
    }

    .rightSectionParent {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      flex: 1;
    }

    .rightSectionWrapper {
      margin-top: 32px;
      align-self: center;
      margin-bottom:23px;
      width:100%;
    }

    .formContainer {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .mainForm {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    .personal {
      font-size: 36px;
      font-weight: 700;
      font-variant: normal;
      margin-bottom: 8px;
      color: var(--marineBlue);
    }

    .personalInfo {
      color: var(--coolGray);
      font-size: 14px;
      font-weight: 450;
    }

    .form {
      display: flex;
      flex-direction: column;
      gap: 24px;
    }

    .fieldParent input {
      width: 100%;
      padding-inline: 8px;
      padding-block: 12px;
      border-radius: 8px;
      border: 1.5px solid var(--lightGray);
      outline: none;
      font-size: 14px;
      font-weight: 600;
      color: var(--marineBlue);
      cursor: pointer;
    }

    .fieldParent input:focus {
      border: 1.5px solid var(--purplishBlue);
    }

    .fieldParent input::placeholder {
      color: var(--coolGray);
      font-size: 14px;
      font-weight: 550;
    }

    .labelErrorParent {
      display: flex;
      flex-direction: row;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 0.5rem;
      align-items: center;
    }

    .error {
/*      display: none;*/
      color: var(--strawberryRed);
      font-weight: 500;
    }

    .showError {
      display: block;
      font-weight: 600;
      font-size: 14px;
    }

    .borderError {
      border: 1.875px solid var(--strawberryRed) !important;
    }

    .hide {
      display: none;
    }

    .blue {
      color: var(--marineBlue) !important;
      font-size: 12px;
    }

    .hideBtn {
      visibility: hidden;
    }

    .showPrice {
      display: block;
    }

    .btnWrapper {
      display: flex;
      flex-direction: row;
      gap:38px;
      align-items: center;
      align-self: center;
      justify-content: space-between;
      padding-bottom: 16px;
    }

    .next {
      width: 100px;
      font-size: 14px;
      padding-inline: 4px;
      height: 44px;
      border-radius: 5px;
      font-weight: 700;
      color: var(--white);
      background-color: var(--marineBlue);
      border: 1px solid var(--marineBlue);
      display: flex;
      flex-direction: row;
      justify-content: center;
      align-items: center;
      cursor: pointer;
      transition: all ease-out 0.2s;
    }

    .next.confirm {
      background-color: var(--purplishBlue) !important;
      border: 1px solid var(--purplishBlue) Im !important;
    }

    .prev {
      color: var(--coolGray);
      font-weight: 700;
      cursor: pointer;
      transition: all ease-out 0.2s;
    }

    .prev:active {
      transform: translateY(2px);
    }

    .planParent {
      display: flex;
      flex-direction: row;
      justify-content: space-between;
      gap: 16px;
      margin-top: 16px;
    }

    .plan {
      padding: 16px;
      border-radius: 8px;
      background-color: var(--white);
      cursor: pointer;
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 40px;
      min-height: 100px;
      border: 1.875px solid var(--lightGray);
      box-shadow: rgba(9, 30, 66, 0.25) 0px 1px 1px, rgba(9, 30, 66, 0.13) 0px 0px 0px 0px;
    }

    .price {
      font-weight: 500;
      color: gray;
    }

    .plan img {
      width: 32px;
      height: 32px;
    }

    .planTitle {
      font-weight: 700;
      color: var(--marineBlue);
    }

    .innerPlan {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .plan.border {
      border: 1.875px solid var(--purplishBlue);
      background-color: var(--magnolia);
    }


    .random {
      font-size: 14px;
      color: var(--coolGray);
      font-weight: 500;
    }

    /* Check Box UI*/

    .planTypeParent {
      display: flex;
      flex-direction: row;
      justify-content: center;
      gap: 24px;
      align-items: center;
      margin-top: 16px;
    }

    .switchType {
      color: var(--coolGray);
      font-weight: 700;
    }

    .activeType {
      color: var(--marineBlue);
    }

    .switch {
      position: relative;
      display: inline-block;
      width: 48px;
      height: 24px;
    }

    .switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: var(--marineBlue);
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 16px;
      width: 16px;
      left: 4px;
      bottom: 4px;
      background-color: var(--white);
      -webkit-transition: .4s;
      transition: .4s;
    }

    input[type="checkbox"]:checked+.slider::before {
      -webkit-transform: translateX(24px);
      -ms-transform: translateX(24px);
      transform: translateX(24px);
    }

    .slider.round {
      border-radius: 16px;
    }

    .slider.round::before {
      border-radius: 50%;
    }

    /* Check Boxes*/
    .checkBoxesParent {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .checkBoxContainer {
      display: flex;
      flex-direction: row;
      justify-content: space-between;
      align-items: center;
      padding: 16px;
      border-radius: 8px;
      border: 1.875px solid var(--lightGray);
      cursor: pointer;
    }

    .checkBoxInfo {
      display: flex;
      gap: 24px;
      cursor: pointer;
    }

    .checkBoxInfo p {
      margin: 0;
      margin-block: 4px;
      align-items: center;
    }

    .checkBoxContainer.cardBorder {
      border: 1.875px solid var(--purplishBlue);
      background-color: var(--alabaster);
    }

    .checkBoxInfo input[type="checkbox"] {
      width: 20px;
      height: 20px;
      border-radius: 4px;
      vertical-align: middle;
      cursor: pointer;
      accent-color: var(--purplishBlue);
      margin-top: 8px;
      border: 1.875px solid var(--lightGray) !important;
    }

    .addTitle {
      font-weight: 700;
      color: var(--marineBlue);
    }

    .addOnPrice {
      color: var(--purplishBlue);
      font-weight: 600;
    }

    /* Summary  */

    .billingContainer {
      display: flex;
      flex-direction: column;
      gap: 16px;
      border-radius: 8px;
    }

    .billingParent {
      display: flex;
      width: 100%;
      flex-direction: column;
      padding: 24px;
      background-color: var(--magnolia);
      border-radius: 8px;
    }

    .planInfo {
      display: flex;
      justify-content: space-between;
      border-bottom: 1.875px solid var(--lightGray);
      padding-bottom: 20px;
    }

    .planInfo p {
      margin: 0;
    }

    .selectedPlan {
      font-weight: 700;
      font-size: 14px;
      color: var(--marineBlue);
    }

    .billingContainer {
      margin-top: 16px;
    }

    .selectedPlanBill {
      color: var(--marineBlue);
      font-weight: 700;
      font-size: 14px;
    }

    .changeLink {
      text-decoration: underline;
      cursor: pointer;
      color: var(--coolGray);
      font-weight: 500;
      padding-top: 4px;
    }

    .changeLink:hover {
      color: var(--purplishBlue);
    }

    .ON {
      display: flex;
      flex-direction: row;
      justify-content: space-between;
    }

    .ON p {
      margin: 0;
    }

    .totalBill {
      display: flex;
      flex-direction: row;
      justify-content: space-between;
      padding: 20px;
      padding-top: 8px;
    }

    .planError {
      color: var(--strawberryRed);
      display: none;
      font-weight: 700;
      margin-bottom: -8px;
    }

    .dynamicData {
      display: flex;
      flex-direction: column;
      gap: 20px;
      padding-top: 16px;
    }

    .adTitle {
      color: var(--coolGray);
      font-weight: 500;
      font-size: 14px;
      margin-left: 4px;
    }

    .adPrice {
      color: var(--marineBlue);
      font-weight: 500;
      font-size: 14px;
    }

    .finalPrice {
      color: var(--purplishBlue);
      font-size: 20px;
      font-weight: 700;
    }

    /*Thank you*/
    .thankContainer {
      min-height: 300px;
      display: flex;
      flex-direction: row;
      align-items: flex-end;
      justify-content: center;
    }

    .thankParent {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
    }

    .thankParent img {
      width: 64px;
      height: 64px;
    }

    .thankyou {
      font-size: 32px;
      font-weight: 700;
      margin-top: 12px;
    }

    .thankMsg {
      max-width: 390px;
      text-align: center;
      font-size: 14px;
      color: var(--coolGray);
      font-weight: 450;
      line-height: 20px;
    }

    .card::before {
        content: '';
        @apply absolute inset-0 opacity-0 transition-opacity duration-300 ease-in z-0;
        background: linear-gradient(45deg, rgba(255,255,255,0.1), rgba(255,255,255,0));
    }

    .card:hover::before {
        @apply opacity-100;
    }

    .card.blue {
        background: var(--marineBlue);
    }

    .card.white {
        background: white;
    }
    .ListAPropertyCardSec .card{
        transition:all .5s linear;
    }
    .ListAPropertyCardSec .card h2 {
        font-size:19px;
    }
    .ListAPropertyCardSec .card .leading-relaxed {
        font-size:15px;
    }
    .ListAPropertyCardSec .card:hover{
        background:var(--marineBlue);
    }
    .ListAPropertyCardSec .card:hover .card-content h2{
        color:#fff;
    }
    .ListAPropertyCardSec .card:hover .card-content p{
        color:#fff;
    }
    
    @media (max-width:767px){
        .formParentWrapper{
            margin-top:0;
        }
        .step{
            width:38px;
            height:38px;
            font-size:17px;
        }
        .label{
            font-size:17px;
        }
        
    }
    
 
</style>
<style>
    .normalSelect:hover{
        background: #f6f3f4;
    }
    .selectActive{
        border: 1px solid #22B286;
        color: #22B286;
        background: #f2fffb!important;
    }
</style>
<script>
    document.addEventListener("DOMContentLoaded", function () {
      document.querySelectorAll('.selectOne').forEach(function(element) {
        element.addEventListener('click', function() {
          document.querySelectorAll('.selectOne').forEach(function(el) {
            el.classList.remove('selectActive');
          });
          this.classList.add('selectActive');
        });
      });
    });
    document.addEventListener("DOMContentLoaded", function () {
      document.querySelectorAll('.selectTwo').forEach(function(element) {
        element.addEventListener('click', function() {
          document.querySelectorAll('.selectTwo').forEach(function(el) {
            el.classList.remove('selectActive');
          });
          this.classList.add('selectActive');
        });
      });
    });
</script>
      <!--banner-->
      <div class="propertyTruckBanner relative lg:h-[420px] h-[250px]">
          <img src="{{ asset('public/frontend/img/') }}/aboutBannerImg.jpeg" class="w-full h-[100%] object-cover object-center">
          <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(270deg,_#08254c,_#0b0c10)] opacity-40 z-10"></div>
          <div class="aboutUsBannerContentr absolute z-[99] top-[0] left-[0] w-full h-full">
              <div class="flex justify-start items-center px-[10%] w-full h-full">
                  <h2 class="text-white lg:text-[40px] text-[32px] text-center w-full">Edit a Property</h2>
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
      <div
      class="popup-modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-999999999 hidden"
    >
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
      <div>
        <label class="block lg:text-[16px] text-[15px] font-medium text-gray-700 mb-3">Email</label>
        <input
          type="email"
          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none"
          placeholder="you@example.com"
        />
      </div>
      <div>
        <label class="block lg:text-[16px] text-[15px] font-medium text-gray-700 mb-3">Contact Number</label>
            <input id="phone" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none" type="tel" name="phone" />
      </div>
      <div>
        <label class="block lg:text-[16px] text-[15px] font-medium text-gray-700 mb-3">Message</label>
        <textarea
          type="text"
          class="w-full border border-gray-300 rounded px-3 py-2 resize-none focus:outline-none"
          placeholder="Message"
        ></textarea>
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
      
      <!--inner content-->
      <div class="InnerContent px-[10%] mt-20">
          <h2 class="text-black lg:text-[34px] text-[25px] lg:mt-10 mt-0 mb-5 text-center">Edit Your Property with Property Truck – Your Trusted Partner</h2>
          <div class="lg:w-[80%] w-[100%] mx-auto">
              <p class="text-center lg:text-[16px] text-[14px]">At Property Truck, we don't just list your property — we drive results. When you choose to list with us, you're tapping into a network of local experts, smart technology, and non-stop support designed to get your property sold or rented faster, and for the best possible value.</p>
          </div>
      </div>
       
       <!--multitab sec-->
      <form method="post" id="propertyForm" action="{{ route('updateProperty'); }}" enctype="multipart/form-data">
       <div class="formParentWrapper grid grid-cols-[20% auto] gap-[34px]" data-step="1" style="padding:0 10%">
          <div class="col-span-2">
            <h2 class="text-black lg:text-[34px] text-[25px] lg:mt-10 mt-0 lg:mb-8 mb-5 text-center">
              Edit a Property
            </h2>
            <div class="mb-8">
              <p class="text-black text-[18] lg:text-[22px] font-medium mb-3 text-center">You are looking to:</p>
              <div class="flex gap-5 flex-wrap justify-center my-5">
                <button type="button" data-action="{{ route('getPropertyCategoryList') }}" onclick="handleListingType(this)" value="sale" class="px-4 text-[13px] lg:text-[16px] py-1 rounded-full border border-gray-300 text-gray-700 bg-white font-medium normalSelect selectOne {{ $property->listingType == 'sale'? 'selectActive':'' }}">
                  Sale
                </button>
                <button type="button" data-action="{{ route('getPropertyCategoryList') }}" onclick="handleListingType(this)" value="rent" class="px-4 text-[13px] lg:text-[16px] py-1 rounded-full border border-gray-300 text-gray-700 bg-white font-medium normalSelect selectOne {{ $property->listingType == 'rent'? 'selectActive':'' }}">
                  Rent
                </button>
                <input id="listingType" type="hidden" name="listingType" value="{{ $property->listingType }}">
              </div>
            </div>
            <div class="grid lg:grid-cols-3 grid-cols-1 gap-x-[40px]">
                  <div class="mb-4">
                   <label for="name" class="block mb-2 text-[13] lg:text-[16px]">Name <span class="text-red-500">*</span></label>
                   <input type="text" id="name" name="name" placeholder="Name" class="w-full p-1 border rounded" value="{{ $property->name }}" readonly>
                   <span id="nameErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                   <label for="email" class="block mb-2 text-[13] lg:text-[16px]">Email <span class="text-red-500">*</span></label>
                   <input type="text" id="email" name="email" placeholder="Email" class="w-full p-1 border rounded" value="{{ $property->email }}" readonly>
                   <span id="emailErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                   <label for="contact" class="block mb-2 text-[13] lg:text-[16px]">Contact Number <span class="text-red-500">*</span></label>
                   <input type="text" id="contact" name="contact" placeholder="Contact Number" class="w-full p-1 border rounded" value="{{ $property->number }}">
                   <span id="contactErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                    <label for="emirates" class="block mb-2 text-[13] lg:text-[16px]">Emirates <span class="text-red-500">*</span></label>
                    <select data-action="{{ route('getNeighbourhood') }}" onchange="getNeighbourhood(this)" id="emirates" name="emirates" class="w-full p-1 border rounded">
                      <option value="">Select Emirates</option>
                      @if($cities->count())
                        @foreach($cities as $city)
                          <option {{ $property->cityId == $city->id? 'selected':'' }} value="{{ $city->id }}">{{ $city->city }}</option>
                        @endforeach
                      @endif 
                    </select>
                    <span id="emiratesErr" class="error text-sm"></span>
                 </div>
                 
                 <div class="mb-4">
                   <label for="propertyCategory" class="block mb-2 text-[13] lg:text-[16px]">Property Category <span class="text-red-500">*</span></label>
                   <select data-action="{{ route('getPropertyTypeList') }}" onclick="handlePropertyCategory(this)" id="propertyCategory" name="propertyCategory" class="w-full p-1 border rounded">
                     <option value="">Select Property Category</option>
                     @if($propertyCategoryList->count())
                        @foreach($propertyCategoryList as $propertyCategory)
                          <option {{ $property->propertyCategory == $propertyCategory->id? 'selected':'' }} value="{{ $propertyCategory->id }}">{{ $propertyCategory->name }}</option>
                        @endforeach
                      @endif 
                   </select>
                   <span id="propertyCategoryErr" class="error text-sm"></span>
                 </div>

                 <div class="mb-4">
                   <label for="propertyType" class="block mb-2 text-[13] lg:text-[16px]">Property Type</label>
                   <select id="propertyType" name="propertyType" class="w-full p-1 border rounded">
                     <option value="">Select Property Type</option>
                     @if($propertyTypes->count())
                        @foreach($propertyTypes as $propertyType)
                          <option {{ $property->propertyType == $propertyType->id? 'selected':'' }} value="{{ $propertyType->id }}">{{ $propertyType->name }}</option>
                        @endforeach
                      @endif 
                   </select>
                   <span id="propertyTypeErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4 land">
                   <label for="bedroom" class="block mb-2 text-[13] lg:text-[16px]">Bedrooms <span class="text-red-500">*</span></label>
                   <select id="bedroom" name="bedroom" class="w-full p-1 border rounded">
                     <option {{ $property->bedrooms == 1? 'selected':'' }} value="1">1</option>
                     <option {{ $property->bedrooms == 2? 'selected':'' }} value="2">2</option>
                     <option {{ $property->bedrooms == 3? 'selected':'' }} value="3">3</option>
                     <option {{ $property->bedrooms == 4? 'selected':'' }} value="4">4</option>
                     <option {{ $property->bedrooms == 5? 'selected':'' }} value="5">5</option>
                   </select>
                   <span id="bedroomErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4 land">
                   <label for="bathrooms" class="block mb-2 text-[13] lg:text-[16px]">Bathrooms <span class="text-red-500">*</span></label>
                   <select id="bathrooms" name="bathrooms" class="w-full p-1 border rounded">
                     <option {{ $property->bathrooms == 1? 'selected':'' }} value="1">1</option>
                     <option {{ $property->bathrooms == 2? 'selected':'' }} value="2">2</option>
                     <option {{ $property->bathrooms == 3? 'selected':'' }} value="3">3</option>
                     <option {{ $property->bathrooms == 4? 'selected':'' }} value="4">4</option>
                     <option {{ $property->bathrooms == 5? 'selected':'' }} value="5">5</option>
                   </select>
                   <span id="bathroomsErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4 land">
                   <label for="furnished" class="block mb-2 text-[13] lg:text-[16px]">Is it furnished? <span class="text-red-500">*</span></label>
                   <select id="furnished" name="furnished" class="w-full p-1 border rounded">
                     <option {{ $property->isFurnished == 'yes'? 'selected':'' }} value="yes">yes</option>
                     <option {{ $property->isFurnished == 'no'? 'selected':'' }} value="no">no</option>
                   </select>
                   <span id="furnishedErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                   <label for="listedby" class="block mb-2 text-[13] lg:text-[16px]">Listed by <span class="text-red-500">*</span></label>
                   <select id="listedby" name="listedby" class="w-full p-1 border rounded">
                     <option {{ $property->listedBy == 'landlord'? 'selected':'' }} value="landlord">Landlord</option>
                     <option {{ $property->listedBy == 'agent'? 'selected':'' }} value="agent">Agent</option>
                     <option {{ $property->listedBy == 'developer'? 'selected':'' }} value="developer">Developer</option>
                   </select>
                   <span id="listedbyErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                   <label for="occupancystatus" class="block mb-2 text-[13] lg:text-[16px]">Occupancy Status <span class="text-red-500">*</span></label>
                   <select id="occupancystatus" name="occupancystatus" class="w-full p-1 border rounded">
                        <option value="">Select Status</option>
                        <option {{ $property->occupancyStatus == 'Occupied'? 'selected':'' }} value="Occupied">Occupied</option>
                        <option {{ $property->occupancyStatus == 'Vacant'? 'selected':'' }} value="Vacant">Vacant</option>
                        <option {{ $property->occupancyStatus == 'Under Maintenance'? 'selected':'' }} value="Under Maintenance">Under Maintenance</option>
                        <option {{ $property->occupancyStatus == 'Reserved'? 'selected':'' }} value="Reserved">Reserved</option>
                        <option {{ $property->occupancyStatus == 'Under Construction'? 'selected':'' }} value="Under Construction">Under Construction</option>
                        <option {{ $property->occupancyStatus == 'Temporarily Vacant'? 'selected':'' }} value="Temporarily Vacant">Temporarily Vacant</option>
                        <option {{ $property->occupancyStatus == 'Not Applicable'? 'selected':'' }} value="Not Applicable">Not Applicable</option>
                   </select>
                   <span id="occupancystatusErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                   <label for="neighbourhood" class="block mb-2 text-[13] lg:text-[16px]">Neighbourhood <span class="text-red-500">*</span></label>
                   <select id="neighbourhood" name="neighbourhood[]" class="w-full p-1 border rounded" multiple>
                    @if($neighbourhoodList->count())
                      @foreach($neighbourhoodList as $neighbourhoodL)
                        <option 
                          value="{{ $neighbourhoodL->id }}" 
                          {{ in_array($neighbourhoodL->id, $selNeighbourhoodList) ? 'selected' : '' }}>
                          {{ $neighbourhoodL->name }}
                        </option>
                      @endforeach
                    @endif
                   </select>
                   <span id="neighbourhoodErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                   <label for="area" class="block mb-2 text-[13] lg:text-[16px]">Covered Area (Sqft) <span class="text-red-500">*</span></label>
                   <input type="number" id="area" name="area" placeholder="Enter Area in Sqft" class="w-full p-1 border rounded" value="{{ $property->coveredArea }}">
                   <span id="areaErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                   <label for="size" class="block mb-2 text-[13] lg:text-[16px]">Total Size (Sqft) <span class="text-red-500">*</span></label>
                   <input type="number" id="size" name="size" placeholder="Enter Size in Sqft" class="w-full p-1 border rounded" value="{{ $property->totalSize }}">
                   <span id="sizeErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4 land">
                   <label for="units" class="block mb-2 text-[13] lg:text-[16px]">Available Units <span class="text-red-500">*</span></label>
                   <input type="number" id="units" name="units" placeholder="Enter Number of Units" class="w-full p-1 border rounded" value="{{ $property->units }}">
                   <span id="unitsErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                   <label for="price" class="block mb-2 text-[13] lg:text-[16px]">Price (AED) <span class="text-red-500">*</span></label>
                   <input type="number" id="price" name="price" placeholder="Enter Price" class="w-full p-1 border rounded" value="{{ $property->price }}">
                   <span id="priceErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                   <label for="location" class="block mb-2 text-[13] lg:text-[16px]">Property Location, Road, Street <span class="text-red-500">*</span></label>
                   <input type="text" id="location" name="location" placeholder="Enter Location" class="w-full p-1 border rounded" value="{{ $property->propertyLocation }}">
                   <span id="locationErr" class="error text-sm"></span>
                </div>
                <div class="mb-4 land">
                   <label for="communityfee" class="block mb-2 text-[13] lg:text-[16px]">Annual community fee (optional)</label>
                   <input type="text" id="communityfee" name="communityfee" placeholder="Annual Community fee" class="w-full p-1 border rounded" value="{{ $property->acf }}">
                   <span id="communityfeeErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                   <label for="buytransferfee" class="block mb-2 text-[13] lg:text-[16px]">Buyer Transfer Fee (optional)</label>
                   <input type="text" id="buyertransferfee" name="buyertransferfee" placeholder="Buyer Transfer fee" class="w-full p-1 border rounded" value="{{ $property->btf }}">
                   <span id="buyertransferfeeErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                   <label for="sellertrasnferfee" class="block mb-2 text-[13] lg:text-[16px]">Seller Transfer fee (optional)</label>
                   <input type="text" id="sellertransferfee" name="sellertransferfee" placeholder="Seller Transfer fee" class="w-full p-1 border rounded" value="{{ $property->stf }}">
                   <span id="sellertransferfeeErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4 land">
                   <label for="maintenancefee" class="block mb-2 text-[13] lg:text-[16px]">Maintenance Fee (optional)</label>
                   <input type="text" id="maintenancefee" name="maintenancefee" placeholder="Maintenance Fee" class="w-full p-1 border rounded" value="{{ $property->mf }}">
                   <span id="maintenancefeeErr" class="error text-sm"></span>
                 </div>
                 <div class="mb-4">
                   <label for="status" class="block mb-2 text-[13] lg:text-[16px]">Status <span class="text-red-500">*</span></label>
                   <select id="status" name="status" class="w-full p-1 border rounded">
                     <option {{ $property->status == 'active'? 'selected':'' }} value="active">Active</option>
                     <option {{ $property->status == 'inactive'? 'selected':'' }} value="inactive">Inactive</option>
                   </select>
                   <span id="statusErr" class="error text-sm"></span>
                 </div>
            </div>
            
            <div class="mt-5 mb-10">
                <label class="w-[100%] block lg:text-[18px] text-[14px] mb-[10px]">Description</label>
                <textarea data-editor="true" data-height="300" id="description" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 editor" placeholder="Description">{{ $property->description }}</textarea>
                <span id="descriptionErr" class="error text-sm"></span>
            </div>

            <div class="mt-5 mb-10">
              <label class="w-[100%] block lg:text-[18px] text-[14px] mb-[10px]">Youtube URL</label>
              <input type="text" id="youtubeUrl" name="youtubeUrl" placeholder="Enter Youtube URL" class="w-full p-1 border rounded" value="{{ $youtubeUrl }}">
              <span id="youtubeUrlErr" class="error text-sm"></span>
            </div>

            @if($amenities->count())
            <div class="flex justify-center flex-col items-center mt-5 mb-10 land">
                 <label class="w-[100%] block lg:text-[18px] text-[14px]">Amenities</label>
                <div class="grid lg:grid-cols-5 grid-cols-3 gap-[40px] mt-6">
                  @foreach($amenities as $amenity)
                  <label class="flex items-baseline">
                    <input {{ in_array($amenity->id, $selAmenityList) ? 'checked' : '' }} type="checkbox" name="amenities[]" value="{{ $amenity->id }}" class="mr-2">
                    <span class="lg:text-[16px] text-[13px] text-left text-left">{{ $amenity->title }}</span>
                  </label>
                  @endforeach
                </div>
                <span id="amenitiesErr" class="error text-sm"></span>
            </div>
            @endif
            <div class="grid lg:grid-cols-2 grid-cols-1 gap-[20px] mt-6">
                <div class="mb-4">
                    <label class="block mb-5 lg:text-[18px] text-[14px]">Upload Images (Up to 15)</label>
                    <div class="border-2 border-dashed border-gray-300 py-12 px-4 text-center rounded cursor-pointer bg-gray-50 hover:bg-gray-100 transition" id="imagesDropZone">
                      <p id="imagesText">Drag and drop images here or click to upload</p>
                      <input name="images[]" type="file" id="imagesInput" class="hidden" accept="image/*" multiple="" onchange="handleFileUpload(event, 'images')" max="15">
                    </div>
                    <span id="imagesErr" class="error text-sm"></span>

                    <div class="flex flex-wrap gap-4">
                      @foreach($propertyImages as $image)
                        <div id="doc{{ $image->id }}" class="relative w-22 h-22 rounded overflow-hidden border mt-5">
                          <!-- <img src="{{ url('public/storage/'.$image->path) }}" alt="Uploaded Image" class="object-cover w-full h-full" /> -->
                          <img src="{{ url('public/'.$image->path) }}" alt="Uploaded Image" class="object-cover w-full h-full" />
                          <button 
                            type="button"
                            onclick="removeDoc('{{ $image->id }}', '{{ $image->propertyId }}')" 
                            class="cursor-pointer absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm hover:bg-red-600"
                            title="Remove">
                            ×
                          </button>
                        </div>
                      @endforeach
                    </div>

                </div>

                <div class="mb-4">
                  <label class="block mb-5 lg:text-[18px] text-[14px]">Upload EID (Optional)</label>
                  <div class="border-2 border-dashed border-gray-300 py-12 px-4 text-center rounded cursor-pointer bg-gray-50 hover:bg-gray-100 transition" id="eidDropZone">
                    <p id="eidText">Drag and drop passport here or click to upload</p>
                    <input name="eid" type="file" id="eidInput" class="hidden" accept=".pdf,.jpg,.png,.jpeg" onchange="handleFileUpload(event, 'eid')">
                  </div>
                  <span id="eidInputErr" class="error text-sm"></span>

                  @if($eid)
                  <div id="doc{{ $eid->id }}" class="flex flex-wrap gap-4">
                      <div class="relative w-22 h-22 rounded overflow-hidden border mt-5">
                        <!-- <img src="{{ url('public/storage/'.$eid->path) }}" alt="EID" class="object-cover w-full h-full" /> -->
                        <img src="{{ url('public/'.$eid->path) }}" alt="EID" class="object-cover w-full h-full" />
                        <button 
                          type="button"
                          onclick="removeDoc('{{ $eid->id }}', '{{ $eid->propertyId }}')" 
                          class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm hover:bg-red-600"
                          title="Remove">
                          ×
                        </button>
                      </div>
                  </div>
                  @endif

                </div>

                <div class="mb-4">
                    <label class="block mb-5 lg:text-[18px] text-[14px]">Upload Title Deed (Optional)</label>
                    <div class="border-2 border-dashed border-gray-300 px-4 py-12 text-center rounded cursor-pointer bg-gray-50 hover:bg-gray-100 transition" id="titleDeedDropZone">
                      <p id="titleDeedText">Drag and drop title deed here or click to upload</p>
                      <input name="titleDeed" type="file" id="titleDeedInput" class="hidden" accept=".pdf,.jpg,.png,.jpeg" onchange="handleFileUpload(event, 'titleDeed')">
                    </div>
                    <span id="titleDeedErr" class="error text-sm"></span>

                    @if($passport)
                    <div id="doc{{ $passport->id }}" class="flex flex-wrap gap-4">
                        <div class="relative w-22 h-22 rounded overflow-hidden border mt-5">
                          <!-- <img src="{{ url('public/storage/'.$passport->path) }}" alt="EID" class="object-cover w-full h-full" /> -->
                          <img src="{{ url('public/'.$passport->path) }}" alt="EID" class="object-cover w-full h-full" />
                          <button 
                            type="button"
                            onclick="removeDoc('{{ $passport->id }}', '{{ $passport->propertyId }}')" 
                            class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm hover:bg-red-600"
                            title="Remove">
                            ×
                          </button>
                        </div>
                    </div>
                    @endif

                </div>

                <div class="mb-4">
                    <label class="block mb-5 lg:text-[18px] text-[14px]">Upload Passport (Optional)</label>
                    <div class="border-2 border-dashed border-gray-300 py-12 px-4 text-center rounded cursor-pointer bg-gray-50 hover:bg-gray-100 transition" id="passportDropZone">
                      <p id="passportText">Drag and drop passport here or click to upload</p>
                      <input name="passport" type="file" id="passportInput" class="hidden" accept=".pdf,.jpg,.png,.jpeg" onchange="handleFileUpload(event, 'passport')">
                    </div>
                    <span id="passportErr" class="error text-sm"></span>

                    @if(!empty($titleDeed))
                    <div id="doc{{ $titleDeed->id }}" class="flex flex-wrap gap-4">
                        <div class="relative w-22 h-22 rounded overflow-hidden border mt-5">
                          <!-- <img src="{{ url('public/storage/'.$titleDeed->path) }}" alt="EID" class="object-cover w-full h-full" /> -->
                          <img src="{{ url('public/'.$titleDeed->path) }}" alt="EID" class="object-cover w-full h-full" />
                          <button 
                            type="button"
                            onclick="removeDoc('{{ $titleDeed->id }}', '{{ $titleDeed->propertyId }}')" 
                            class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm hover:bg-red-600"
                            title="Remove">
                            ×
                          </button>
                        </div>
                    </div>
                    @endif

                </div>
                <!-- <div class="mb-4">
                    <label class="block mb-5 lg:text-[18px] text-[14px]">Upload Video (Optional)</label>
                    <div class="border-2 border-dashed border-gray-300 py-12 px-4 text-center rounded cursor-pointer bg-gray-50 hover:bg-gray-100 transition" id="videoDropZone">
                      <p id="videoText">Drag and drop video here or click to upload</p>
                      <input name="video" type="file" id="videoInput" class="hidden" accept="video/*" onchange="handleFileUpload(event, 'video')">
                    </div>
                  </div> -->
            </div>
            <input type="hidden" name="id" value="{{ $property->id }}">
            <button id="propertyFormBtn" type="submit" class="w-full md:w-[40%] text-[16px] lg:text-[22px] bg-[#02295a] mt-5 text-white py-2 rounded-lg transition cursor-pointer mx-auto block mb-10">Submit</button>
          </div>
        </div>
      </form>

      <script type="text/javascript">
        
        @if($editor)            
          createCkeditor();
        @endif

        $("#neighbourhood").select2({
          allowClear: false,
          minimumResultsForSearch: 5,
          placeholder: 'Select Neighbourhood'
        });

        const checkPropertyCategory = () => {

          var listingType = $("#listingType").val();
          var propertyCategory = $("#propertyCategory").find(':selected').text();
          
          if (propertyCategory.toLowerCase() == 'land') {
            $(".land").hide();
          } else {
            $(".land").show();
          }

        }

        checkPropertyCategory();

        const removeDoc = (id, propertyId) => {
          $.ajax({
            url: '{{ route("deletePropertyDocument") }}',
            type: 'POST',
            dataType: 'json',
            data: {id: id, propertyId: propertyId},
            beforeSend: function() {
              
            }, success: function(res) {
              
              if (!res.status) {
                if (res.error == 'field') {
                  //$('.error').show();
                  $.each(res.errors, function(index, val) {
                    $(`#otpForm .${index}Err`).html(val);
                  });

                } else {
                  toastr.error(res.msg);
                }
              } else {
                
                $(`#doc${id}`).remove();

                toastr.success(res.msg);

              }

            }, error: function (xhr, status, error) {            
                    var errorMessage = xhr.responseJSON;
                    toastr.error(errorMessage.message);
                }
          })
        } 

      </script>
@endsection