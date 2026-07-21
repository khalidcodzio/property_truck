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
</style>
<!--banner-->
<div class="propertyTruckBanner relative lg:h-[420px] h-[250px]">
  <img src="{{ asset('public/frontend/img/') }}/aboutBanner.jpg" class="w-full h-[100%] object-cover object-center">
  <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(270deg,_#08254c,_#0b0c10)] opacity-40 z-10"></div>
  <div class="aboutUsBannerContentr absolute z-[99] top-[0] left-[0] w-full h-full">
      <div class="flex justify-start items-center px-[10%] w-full h-full">
          <h2 class="text-white lg:text-[40px] text-[32px] text-center w-full">Reset Password</h2>
      </div>
  </div>
</div>

<div class="transition-transform duration-500 relative lg:w-[32%] w-[90%] mx-auto my-20 h-full">
 <div class="inset-0 bg-black rounded-xl md:px-8 px-4 pt-9 pb-12 shadow-lg backface-hidden">
    <h2 class="lg:text-3xl text-2xl font-semibold text-center text-gray-800 dark:text-white mb-4">Reset Your Password?</h2>
    <p class="text-white text-sm md:text-lg mb-5 text-center">Create a new password</p>
    <form action="{{ route('doResetPassword') }}" id="resetPasswordForm" class="space-y-4">
        
        <input name="password" type="password" placeholder="Password" class="w-full mb-2 px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-500 bg-white dark:border-gray-600 text-[var(--blue-color)]">
        <span class="passwordErr error text-white text-xs"></span>

        <input name="confirmPassword" type="password" placeholder="Confirm Password" class="w-full mb-2 px-4 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-500 bg-white dark:border-gray-600 text-[var(--blue-color)]">
        <span class="confirmPasswordErr error text-white text-xs"></span>

        <input type="hidden" name="token" value="{{ $user->token }}">

        <button id="resetPasswordFormBtn" class="w-fit px-6 mx-auto mt-3 block bg-[#02295a] text-white py-2 rounded-lg hover:bg-[#02295ad1] transition cursor-pointer font-bold">Update Password</button>
    </form>
</div>
</div>

@endsection