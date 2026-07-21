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