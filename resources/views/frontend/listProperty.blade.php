@extends('vwFrontMaster')

@section('content')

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
      display: none;
      color: var(--strawberryRed);
      font-weight: 600;
      font-size: 12px;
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

          const buttonValue = this.value;
          document.getElementById('userType').value = buttonValue;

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
                  <h2 class="text-white lg:text-[40px] text-[32px] text-center w-full">List a Property</h2>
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
      
      @include('frontend.components.common-popup')
      
      <!--inner content-->
      <div class="InnerContent px-[10%] mt-20">
          <h2 class="text-black lg:text-[34px] text-[25px] lg:mt-10 mt-0 mb-5 text-center">List Your Property with Property Truck – Your Trusted Partner</h2>
          <div class="lg:w-[80%] w-[100%] mx-auto">
              <p class="text-center lg:text-[16px] text-[14px]">At Property Truck, we don't just list your property — we drive results. When you choose to list with us, you're tapping into a network of local experts, smart technology, and non-stop support designed to get your property sold or rented faster, and for the best possible value.</p>
          </div>
      </div>
      
      <!--cards sec-->
      <div class="lg:my-16 mb-5 px-[10%]">
         <div class="relative">
             <h2 class="text-black lg:hiddens block lg:text-[34px] text-[25px] mt-10 lg:mb-8 mb-0 text-center">How it works ?</h2>
             
             <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 lg:gap-[18px] gap-[10px] py-5 ListAPropertyCardSec">
                <div class="card bg-[#02295a] relative lg:p-[27px] pt-[15px] pb-[36px] pl-[20px] pr-[20px] rounded-[10px] cursor-pointer transition-all duration-400 ease-[cubic-bezier(0.4,0,0.2,1)] border-2 border-[var(--marineBlue)]">
                    <div class="card-content relative z-10 translate-y-2 transition-all duration-300 ease-in hover:translate-y-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 mb-5 h-10 text-[#02295a]" viewBox="0 0 24 24" fill="#fff">
                          <path d="M4 21V10.186L12 3l8 7.186V21h-6v-5H10v5H4z" />
                        </svg>
                        <h2 class="mb-3 text-white text-center text-2xl lg:text-[22px] h-auto text-left font-bold">Post your Property Ad</h2>
                        <p class="text-base text-white leading-relaxed">Enter all details like locality name, amenities etc. along with uploading Photos</p>
                    </div>
                </div>
                <div class="card bg-[#02295a] relative lg:p-[27px] pt-[15px] pb-[36px] pl-[20px] pr-[20px] rounded-[10px] cursor-pointer transition-all duration-400 ease-[cubic-bezier(0.4,0,0.2,1)] border-2 border-[var(--marineBlue)]">
                    <div class="card-content relative z-10 translate-y-2 transition-all duration-300 ease-in hover:translate-y-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 mb-5 h-10 text-[#02295a]" viewBox="0 0 24 24" fill="#fff">
                          <path d="M2 6a2 2 0 012-2h16a2 2 0 012 2v10a2 2 0 01-2 2h-5l-3 3-3-3H4a2 2 0 01-2-2V6z" />
                        </svg>
                        <h2 class="mb-3 text-white text-center text-2xl lg:text-[22px] h-auto text-left font-bold">Check Responses on Dashboard</h2>
                        <p class="text-base text-white leading-relaxed">Get access to Buyer/Talent contact details & connect easily</p>
                    </div>
                </div>
                <div class="card bg-[#02295a] relative lg:p-[27px] pt-[15px] pb-[36px] pl-[20px] pr-[20px] rounded-[10px] cursor-pointer transition-all duration-400 ease-[cubic-bezier(0.4,0,0.2,1)] border-2 border-[var(--marineBlue)]">
                <div class="card-content relative z-10 translate-y-2 transition-all duration-300 ease-in hover:translate-y-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 mb-5 h-10 text-[#02295a]" fill="none" viewBox="0 0 24 24" stroke="#fff">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <h2 class="mb-3 text-white text-center text-2xl lg:text-[22px] h-auto text-left font-bold">Sell/Rent faster with instant Connect</h2>
                    <p class="text-base text-white leading-relaxed">Negotiate with your prospective Buyer/Tenant & mutually close the deal.(site-visit)</p>
                </div>
                </div>
            </div>
         </div>
       </div>
      
      <!--cards sec-->
      <div class="lg:my-16 mb-5 px-[10%]">
         <div class="relative">
             <h2 class="text-black lg:hiddens block lg:text-[34px] text-[25px] mt-10 lg:mb-8 mb-0 text-center">Why Choose Us ?</h2>
             
             <div class="grid grid-cols-1 lg:grid-cols-4 gap-10 lg:gap-[18px] gap-[10px] py-5 ListAPropertyCardSec">
                <div class="card white relative lg:p-[27px] pt-[15px] pb-[36px] pl-[20px] pr-[20px] rounded-[10px] cursor-pointer transition-all duration-400 ease-[cubic-bezier(0.4,0,0.2,1)] border-2 border-[var(--marineBlue)]">
                    <div class="card-content relative z-10 translate-y-2 transition-all duration-300 ease-in hover:translate-y-0">
                        <h2 class="mb-3 text-center text-2xl lg:text-[22px] lg:h-[70px] h-auto text-left font-bold">Local Experts with Real Dubai Know-How</h2>
                        <p class="text-base leading-relaxed">Our area specialists live and breathe the Dubai real estate market. They provide accurate, up-to-date insights tailored to your neighbourhood and property type — so you can make informed decisions with confidence.</p>
                    </div>
                </div>
                <div class="card white relative lg:p-[27px] pt-[15px] pb-[36px] pl-[20px] pr-[20px] rounded-[10px] cursor-pointer transition-all duration-400 ease-[cubic-bezier(0.4,0,0.2,1)] border-2 border-[var(--marineBlue)]">
                    <div class="card-content relative z-10 translate-y-2 transition-all duration-300 ease-in hover:translate-y-0">
                        <h2 class="mb-3 text-center text-2xl lg:text-[22px] lg:h-[70px] h-auto text-left font-bold">300+ Agents Across Dubai</h2>
                        <p class="text-base leading-relaxed">From Downtown to Dubai Marina and every community in between — our brokers are not just agents; they are trusted advisors embedded in the areas they serve.</p>
                    </div>
                </div>
                <div class="card white relative lg:p-[27px] pt-[15px] pb-[36px] pl-[20px] pr-[20px] rounded-[10px] cursor-pointer transition-all duration-400 ease-[cubic-bezier(0.4,0,0.2,1)] border-2 border-[var(--marineBlue)]">
                <div class="card-content relative z-10 translate-y-2 transition-all duration-300 ease-in hover:translate-y-0">
                    <h2 class="mb-3 text-center text-2xl lg:text-[22px] lg:h-[70px] h-auto text-left font-bold">24/7 Support</h2>
                    <p class="text-base leading-relaxed">Real estate doesn’t sleep — and neither do we. Whether it's day or night, our dedicated team is available around the clock to answer your questions, show your property, and close deals fast.</p>
                </div>
                </div>
                <div class="card white relative lg:p-[27px] pt-[15px] pb-[36px] pl-[20px] pr-[20px] rounded-[10px] cursor-pointer transition-all duration-400 ease-[cubic-bezier(0.4,0,0.2,1)] border-2 border-[var(--marineBlue)]">
                <div class="card-content relative z-10 translate-y-2 transition-all duration-300 ease-in hover:translate-y-0">
                    <h2 class="mb-3 text-center text-2xl lg:text-[22px] lg:h-[70px] h-auto text-left font-bold">Sell or Lease Faster. Maximize Your Returns.</h2>
                    <p class="text-base leading-relaxed">With Property Truck’s advanced marketing tools, professional photography, premium listings, and exclusive exposure, your property gets noticed — and sold — faster.</p>
                </div>
                </div>
            </div>
             
             <!--<div class="circle lg:flex hidden z-[9999] w-[190px] h-[190px] rounded-[100%] bg-gradient-to-r from-[#F5F5F5] to-[#FAFAFA] flex justify-center items-center text-[#fff] absolute top-[50%] left-[50%] transform -translate-x-1/2 -translate-y-1/2">-->
             <!--    <h2 class="text-[#00cc99] font-bold text-center text-[22px]">WHY CHOOSE <br> US ?</h2>-->
             <!--</div>-->
         </div>
       </div>
       
       <!--multitab sec-->
       <div class="formParentWrapper grid grid-cols-[20% auto] gap-[34px] text-center" data-step="1" style="padding:0 10%">
          <div class="col-span-2 bg-[image:linear-gradient(270deg,_#08254c,_#0b0c10)] pb-[32px] rounded-[24px] relative z-[1]">
              <div class="bg-[url('https://stg.codzio.com/property-truck/wp-content/themes/realEstate/assets/bg-home.png')] absolute top-0 left-0 bg-cover w-full h-full z-[-1]"></div>
            <h2 class="text-white lg:text-[34px] text-[25px] lg:mt-10 mt-0 lg:mb-8 mb-5 text-center">
              Let's get you started
            </h2>
        
            <!-- Section 1: You are -->
            <!-- <div class="mb-8">
              <p class="text-white lg:text-[24px] text-[18px] font-medium mb-3">You are:</p>
              <div class="flex gap-3 flex-wrap justify-center">
                <button value="owner" class="px-4 text-[15px] lg:text-[20px] py-2 rounded-full border border-gray-300 text-gray-700 bg-white font-medium normalSelect selectOne selectActive">
                  Owner
                </button>
                <button value="agent" class="px-4 text-[15px] lg:text-[20px] py-2 rounded-full border border-gray-300 text-gray-700 bg-white font-medium normalSelect selectOne">
                  Agent
                </button>
              </div>
            </div> -->
        
            <!-- Section 2: You are here to -->
            <!-- <div class="mb-8">
              <p class="text-white lg:text-[24px] text-[18px] font-medium mb-3">You are here to:</p>
              <div class="flex gap-3 flex-wrap justify-center">
                <button class="px-4 text-[15px] lg:text-[20px] py-2 rounded-full border border-gray-300 text-gray-700 bg-white font-medium normalSelect selectTwo selectActive">
                  Sell
                </button>
                <button class="px-4 text-[15px] lg:text-[20px] py-2 rounded-full border border-gray-300 text-gray-700 bg-white font-medium normalSelect selectTwo">
                  Rent/lease
                </button>
              </div>
            </div> -->
            <button class="w-full md:w-[40%] text-[16px] lg:text-[22px] bg-[#fff] mt-5 text-[#002295a] py-2 rounded-lg transition cursor-pointer" onclick="openModal()">Start Now</button>
          </div>
        </div>

@endsection