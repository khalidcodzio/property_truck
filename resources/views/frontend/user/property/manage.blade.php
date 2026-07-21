@extends('vwFrontMaster')

@section('content')

<link href="{{ asset('public/backend') }}/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css"/>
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
.paginate_button.active{
    background: #3e97ff;    
}
.pagination{
    display: flex;
}
.dataTables_info{
    margin-top: 40px;
}
.sorting:before{
    display: none!important;
}
.sorting:after{
    display: none!important;
}
.badge-success{
    background: #50cd89;
    color: #fff;
    border-radius: 4px;
    padding: 4px 10px;
    font-size:12px;
    font-weight: 700;
    margin-right: 20px;
}
table td {
    padding-right: 20px;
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
.form-check.form-check-sm .form-check-input:not(:checked) {
    appearance: none;
    background-color: #f1f1f2;
    height: 1.2rem;
    width: 1.2rem;
    border-radius: 4px;
}
.form-check.form-check-sm .form-check-input:checked {
    background-color: #007bff; 
    height: 1.2rem;
    width: 1.2rem;
    border-radius: 4px;
}

</style>

      <!--banner-->
      <div class="propertyTruckBanner relative lg:h-[420px] h-[250px]">
          <img src="{{ asset('public/frontend/img/') }}/aboutBannerImg.jpeg" class="w-full h-[100%] object-cover object-center">
          <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(270deg,_#08254c,_#0b0c10)] opacity-40 z-10"></div>
          <div class="aboutUsBannerContentr absolute z-[99] top-[0] left-[0] w-full h-full">
              <div class="flex justify-start items-center px-[10%] w-full h-full">
                  <h2 class="text-white lg:text-[40px] text-[32px] text-center w-full">Manage Property</h2>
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
        <button
        type="submit"
        class="bg-[var(--marineBlue)] uppercase mt-5 text-white px-4 py-2 rounded w-full"
      >
        Send Message
      </button>
    </form>
        `
      </div>
    </div>

       <!--multitab sec-->
      
      <div class="formParentWrapper grid grid-cols-[20% auto] gap-[34px]" data-step="1" style="padding:0 10%">
        


        <div class="card card-flush">

                <div class="tab-content">
                                        
                    <!--begin::Tap pane-->
                    <div class="tab-pane fade show active" id="kt_list_widget_10_tab_1">
                        
                        <!--begin::Card header-->
                        <div class="card-header pt-8 flex justify-between items-center mb-12">
                            <div class="card-title bg-[#f9f9f9] rounded-md">
                                <div class="flex items-center position-relative my-1 gap-3 px-4 py-3">
                                    <!-- <i class="ki-outline ki-magnifier fs-1 position-absolute ms-6"></i>     -->
                                    <svg xmlns="http://www.w3.org/200/s0vg" viewBox="0 0 512 512" class="w-[20px] h-[20px]"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6 .1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"/></svg>
                                    <input type="text" onkeyup="search(this.value)" class="form-control form-control-solid" placeholder="Search Property" />
                                </div>
                            </div>
                            <div class="card-toolbar flex items-center justify-center">
                                <div class="flex items-center d-none" data-kt-filemanager-table-toolbar="selected" style="padding-right: 8px">
                                    <div class="fw-semibold me-5">
                                        <span class="me-2 font-[700] text-[12px]" data-kt-filemanager-table-select="selected_count"></span> Selected
                                    </div>
                                    <button style="cursor: pointer;" onclick="startBulkDelete(this)" data-url="{{ route('adminBulkDeleteAmenity') }}" type="button" class="bg-[#f1416c] border border-[#f1416c] px-4 py-3 rounded-md text-[14px] text-white font-[700]" data-kt-filemanager-table-select="delete_selected">
                                        Delete Selected
                                    </button>
                                </div>

                                <a target="_blank" href="{{ route('propertyPage') }}" class="bg-[#5ba7ff] border border-[#5ba7ff] px-4 py-3 rounded-md text-[14px] text-white font-[700]">Add Property</a>
                            </div>
                        </div>
                        <!--end::Card header-->

                        <!--begin::Card body-->
                        <div class="card-body">
                            <!--begin::Table-->
                            <table id="kt_file_manager_list" data-kt-filemanager-table="files" class="table align-middle table-row-dashed fs-6 gy-5">
                                <thead>
                                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="w-10px pe-2">
                                            <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                                <input onclick="bulkSelectData(this)" class="form-check-input" type="checkbox" data-kt-check="false" value="1" />
                                            </div>
                                        </th>
                                        <th class="min-w-100px text-black text-sm">Property ID</th>
                                        <th class="min-w-100px text-black text-sm">Title</th>
                                        <th class="min-w-100px text-black text-sm">Name</th>
                                        <th class="min-w-100px text-black text-sm">Number</th>
                                        <th class="min-w-100px text-black text-sm">Listing Type</th>
                                        <th class="min-w-100px text-black text-sm">Emirates</th>
                                        <th class="min-w-100px text-black text-sm">Property Category</th>
                                        <th class="min-w-100px text-black text-sm">Property Type</th>
                                        <th class="min-w-100px text-black text-sm">Status</th>
                                        <th class="min-w-100px text-black text-sm">Approval</th>
                                        <th class="w-125px text-black text-sm">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="fw-semibold text-gray-600"></tbody>
                            </table>
                            <!--end::Table-->
                        </div>
                        <!--end::Card body-->

                    </div>
                    <!--end::Tap pane-->

                </div>
            </div>




      </div>

    <script type="text/javascript">
        dataUrl = '{{ route("getUserProperty") }}';        
    </script>

    <script src="{{ asset('public/backend') }}/plugins/custom/datatables/datatables.bundle.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.22.0/dist/sweetalert2.all.min.js"></script>
    <script src="{{ asset('public/backend/js/user/property2.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection