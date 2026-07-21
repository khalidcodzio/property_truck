@extends('vwFrontMaster')

@section('content')

<style>
   input[type="range"] {
    -webkit-appearance: none;
    width: 100%;
    height: 6px;
    border-radius: 9999px;
    background: linear-gradient(to right, #082449 0%, #e5e7eb 0%);
    cursor: pointer;
    transition: background 0.3s ease;
  }

  input[type="range"]::-webkit-slider-thumb {
    -webkit-appearance: none;
    height: 20px;
    width: 20px;
    border-radius: 50%;
    background: #082449;
    cursor: pointer;
    border: none;
    /*margin-top: -7px;*/
    position: relative;
    z-index: 2;
  }

  input[type="range"]::-moz-range-thumb {
    height: 20px;
    width: 20px;
    border-radius: 50%;
    background: #082449;
    cursor: pointer;
    border: none;
    position: relative;
    z-index: 2;
  }

  input[type="range"]::-moz-range-track {
    height: 6px;
    border-radius: 9999px;
    background: #e5e7eb;
  }
  .iti--allow-dropdown{
      width:100%;
  }
</style>
 <!--banner-->
      <div class="propertyTruckBanner relative lg:h-[420px] h-[250px]">
          <img src="{{ asset('public/frontend/img/') }}/aboutBannerImg.jpeg" class="w-full h-[100%] object-cover object-center">
          <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(270deg,_#08254c,_#0b0c10)] opacity-40 z-10"></div>
          <div class="aboutUsBannerContentr absolute z-[99] top-[0] left-[0] w-full h-full">
              <div class="flex justify-start items-center px-[10%] w-full h-full">
                  <h2 class="text-white text-[40px] text-center w-full">ROI Calculator
              </div>
          </div>
      </div>
      
  <!--mortgaeg page-->
  <div>
    <div class="flex flex-col md:flex-row space-y-6 md:space-y-0 md:space-x-6 mx-[10%] lg:my-[5%] my-[10%] bg-white rounded-lg shadow-lg calculatorsMainPage">
      <div class="w-full md:w-1/2 py-6 lg:pl-8 pl-[20px] lg:pr-0 pr-[20px] lg:order-[unset] order-2">
        <h2 class="font-semibold mb-4 text-[22px]">What do you want to calculate?</h2>
        <div class="mt-4 space-y-2">
          <form id="calculatorForm">
            <div class="grid lg:grid-cols-[1fr_1fr] grid-cols-[1fr] gap-[12px] mt-[40px]">
                <div class="input-group">
                  <label>Property Price (AED)</label>
                  <input type="range" id="propertyPriceRange" min="200000" max="50000000" step="100000" value="5000000" class="w-full bg-gray-200 cursor-pointer my-[25px]">
                  <input type="number" id="propertyPrice" value="5000000" class="w-full p-2 border rounded">
                </div>
                <div class="input-group">
                  <label>Annual Services Charges (AED)</label>
                  <input type="range" id="serviceChargesRange" min="0" max="500000" step="100" value="2000" class="w-full bg-gray-200 cursor-pointer my-[25px]">
                  <input type="number" id="serviceCharges" value="2000" class="w-full p-2 border rounded">
                </div>
            </div>
           <div class="grid lg:grid-cols-[1fr_1fr] grid-cols-[1fr] gap-[12px] lg:mt-[30px] mt-[0]">
                <div class="input-group mt-5">
                  <label>Additional Charges (AED)</label>
                  <input type="range" id="additionalChargesRange" min="0" max="100000" step="100" value="500" class="w-full bg-gray-200 cursor-pointer my-[25px]">
                  <input type="number" id="additionalCharges" value="500" class="w-full p-2 border rounded">
                </div>
                <div class="input-group mt-5">
                  <label>Annual Rental Price (AED)</label>
                  <input type="range" id="rentalPriceRange" min="0" max="5000000" step="1000" value="150000" class="w-full bg-gray-200 cursor-pointer my-[25px]">
                  <input type="number" id="rentalPrice" value="150000" class="w-full p-2 border rounded">
                </div>
           </div>
          </form>
        </div>
      </div>
      <div class="w-full md:w-1/2 bg-blue-900 text-white p-6 rounded-lg bg-gradient-to-b from-[#1E3A8A] to-[#082449] lg:order-[unset] order-1">
        <h2 class="text-lg font-semibold mb-6">How much will it cost?</h2>
        <div class="space-y-4">
          <div class="mb-12">
            <div class="mb-12">
              <label class="block text-sm mb-1">Loan Amount</label>
              <p class="text-2xl font-bold" id="loanAmount">AED 800,000</p>
            </div>
            <div>
              <label class="block text-sm mb-1">Monthly Payment</label>
              <p class="text-2xl font-bold" id="monthlyPayment">AED 4,218</p>
            </div>
          </div>
          <button class="w-full p-2 bg-white rounded text-black rounded-[7px] font-medium text-[16px] opacity-0 lg:block hidden">Contact Us</button>
          <button class="w-full p-2 bg-white rounded text-black rounded-[7px] font-medium text-[16px] open-popup cursor-pointer">Contact Us</button>
        </div>
      </div>
    </div>
</div>
   
    
    <!--popup -->
    <div class="popup-overlay hidden z-[9999999999] fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50" id="popupOverlay">
     <div class="popup-content bg-white p-6 rounded-lg w-full lg:max-w-[28rem] max-w-[90%] relative shadow-lg">
      <span class="close-icon absolute top-[-20px] right-[17px] text-[53px] cursor-pointer">&times;</span>
      <div class="mb-4">
        <label class="block font-bold mb-1 text-[18px] mb-2">Name *</label>
        <input type="text" placeholder="Name" class="w-full text-[14px] p-2 border border-gray-300 rounded-md" required>
      </div>
      <div class="mb-4">
        <label class="block font-bold mb-1 text-[18px] mb-2">Phone number *</label>
        <input id="phone" class="w-full border border-gray-300 rounded text-[14px] px-3 py-2 focus:outline-none" placeholder="Phone number" type="tel" name="phone" />
      </div>
      <div class="mb-4">
        <label class="block font-bold mb-1 text-[14px]">Email *</label>
        <input type="email" placeholder="Email" class="w-full text-[14px] p-2 border border-gray-300 rounded-md" required>
      </div>
      <div class="mb-4">
        <label class="block font-bold mb-1 text-[18px] mb-2">How do you prefer to be contacted?</label>
        <div class="flex gap-4">
          <label class="flex items-center text-[14px]"><input type="checkbox" class="mr-1"> Call</label>
          <label class="flex items-center text-[14px]"><input type="checkbox" class="mr-1"> WhatsApp</label>
          <label class="flex items-center text-[14px]"><input type="checkbox" class="mr-1"> Email</label>
        </div>
      </div>
      <div class="mb-4">
        <label class="block font-bold mb-1 text-[18px] mb-2">Have you found a property?</label>
        <div class="flex gap-4">
          <label class="flex items-center text-[14px]"><input type="checkbox" class="mr-1"> Yes</label>
          <label class="flex items-center text-[14px]"><input type="checkbox" class="mr-1"> No</label>
        </div>
      </div>
      <div class="mb-4 flex items-center gap-2">
        <input type="checkbox" class="mr-1 text-[14px]" required checked>
        <label class="text-sm text-[12px]">I have read, understood, and accept the Terms and Conditions and Privacy Policy of Property Truck. </label>
      </div>
      <div class="flex w-full justify-between mt-6 justify-center">
        <button class="submit-btn w-full bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 text-[14px]">Submit</button>
      </div>
    </div>
    </div>
    
    <script>
        // popup js
        document.addEventListener('DOMContentLoaded', function() {
          const openPopupBtn = document.querySelector('.open-popup');
          const popupOverlay = document.getElementById('popupOverlay');
          const closeIcon = document.querySelector('.close-icon');
    
          openPopupBtn.addEventListener('click', function() {
            popupOverlay.style.display = 'flex';
          });
    
          closeIcon.addEventListener('click', function() {
            popupOverlay.style.display = 'none';
          });
    
          popupOverlay.addEventListener('click', function(e) {
            if (e.target === popupOverlay) {
              popupOverlay.style.display = 'none';
            }
          });
        });
        
    //   popup js end
    
    // start range calculator js
        document.addEventListener('DOMContentLoaded', function () {
      // Range slider configuration
      const sliders = [
        { rangeId: 'propertyPriceRange', numberId: 'propertyPrice' },
        { rangeId: 'serviceChargesRange', numberId: 'serviceCharges' },
        { rangeId: 'additionalChargesRange', numberId: 'additionalCharges' },
        { rangeId: 'rentalPriceRange', numberId: 'rentalPrice' }
      ];
    
      sliders.forEach(slider => {
        const rangeInput = document.getElementById(slider.rangeId);
        const numberInput = document.getElementById(slider.numberId);
    
        // Update slider background
        function updateSliderBackground() {
          const value = ((rangeInput.value - rangeInput.min) / (rangeInput.max - rangeInput.min)) * 100;
          rangeInput.style.background = `linear-gradient(to right, #082449 0%, #082449 ${value}%, #e5e7eb ${value}%, #e5e7eb 100%)`;
        }
    
        // Sync range and number inputs
        rangeInput.addEventListener('input', function () {
          numberInput.value = rangeInput.value;
          updateSliderBackground();
          calculateCosts();
        });
    
        numberInput.addEventListener('input', function () {
          rangeInput.value = numberInput.value;
          updateSliderBackground();
          calculateCosts();
        });
    
        // Initial setup
        updateSliderBackground();
      });
    
      // Calculate total costs
      function calculateCosts() {
        const propertyPrice = parseFloat(document.getElementById('propertyPrice').value) || 0;
        const serviceCharges = parseFloat(document.getElementById('serviceCharges').value) || 0;
        const additionalCharges = parseFloat(document.getElementById('additionalCharges').value) || 0;
        const rentalPrice = parseFloat(document.getElementById('rentalPrice').value) || 0;
    
        // Example calculation: Assume propertyPrice is the loan amount
        // and service/additional charges contribute to total cost
        const loanAmount = propertyPrice;
        const totalAnnualCost = serviceCharges + additionalCharges + rentalPrice;
    
        // Example EMI calculation: Assume a fixed interest rate (e.g., 3.99%) and loan duration (e.g., 25 years)
        const interestRate = 0.0399 / 12; // 3.99% annual, converted to monthly
        const loanDurationMonths = 25 * 12; // 25 years in months
    
        const monthlyPayment = (loanAmount * interestRate * Math.pow(1 + interestRate, loanDurationMonths)) /
              (Math.pow(1 + interestRate, loanDurationMonths) - 1) +
              (totalAnnualCost / 12); // Add monthly portion of annual costs
    
        // Update UI
        document.getElementById('loanAmount').textContent = `AED ${Math.round(loanAmount).toLocaleString()}`;
        document.getElementById('monthlyPayment').textContent = `AED ${Math.round(monthlyPayment).toLocaleString()}`;
      }
    
      // Add input listeners to all form inputs
      document.querySelectorAll('#calculatorForm input').forEach(input => {
        input.addEventListener('input', calculateCosts);
      });
    
      // Initial calculation
      calculateCosts();
    });
    
    // end range calculator js
        
       
    </script>

@endsection