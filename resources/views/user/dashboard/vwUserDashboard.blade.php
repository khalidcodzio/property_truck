@extends('user.vwUserMaster')

@section('content')

<!--begin::Vendor Stylesheets(used for this page only)-->
<link href="{{ asset('public/backend') }}/plugins/custom/datatables/datatables.bundle.css" rel="stylesheet" type="text/css"/>
<link href="{{ asset('public/backend') }}/plugins/custom/vis-timeline/vis-timeline.bundle.css" rel="stylesheet" type="text/css"/>
<!--end::Vendor Stylesheets-->

<div id="kt_app_content" class="app-content  flex-column-fluid " >


    <!--begin::Content container-->
    <div id="kt_app_content_container" class="app-container  container-fluid ">



        <!--begin::Content container-->
        <div id="kt_app_content_container" class="app-container  container-fluid ">

            <!--begin::Col-->
            <div class="col-md-12">
                <!--begin::Row-->
                <div class="row g-5 g-xl-10">

                    <div class="col-md-3">
                        <div class="card card-flush h-xl-100" style="background-color: #FFBBCC">  
                            <div class="card-header flex-nowrap pt-5">
                                <h3 class="card-title align-items-start flex-column">            
                                    <span class="card-label fw-bold fs-4 text-gray-800">Total Properties</span>
                                </h3>
                            </div>
                            <div class="card-body text-center pt-5">
                                <div class="text-start">            
                                    <span class="d-block fw-bold fs-1 text-gray-800">{{ $totalProperty }}</span>
                                </div>                    
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card card-flush h-xl-100" style="background-color: #FFBBCC">  
                            <div class="card-header flex-nowrap pt-5">
                                <h3 class="card-title align-items-start flex-column">            
                                    <span class="card-label fw-bold fs-4 text-gray-800">Active Properties</span>
                                </h3>
                            </div>
                            <div class="card-body text-center pt-5">
                                <div class="text-start">            
                                    <span class="d-block fw-bold fs-1 text-gray-800">{{ $activeProperty }}</span>
                                </div>                    
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card card-flush h-xl-100" style="background-color: #FFBBCC">  
                            <div class="card-header flex-nowrap pt-5">
                                <h3 class="card-title align-items-start flex-column">            
                                    <span class="card-label fw-bold fs-4 text-gray-800">Inactive Properties</span>
                                </h3>
                            </div>
                            <div class="card-body text-center pt-5">
                                <div class="text-start">            
                                    <span class="d-block fw-bold fs-1 text-gray-800">{{ $inactiveProperty }}</span>
                                </div>                    
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card card-flush h-xl-100" style="background-color: #FFBBCC">  
                            <div class="card-header flex-nowrap pt-5">
                                <h3 class="card-title align-items-start flex-column">            
                                    <span class="card-label fw-bold fs-4 text-gray-800">Pending Properties</span>
                                </h3>
                            </div>
                            <div class="card-body text-center pt-5">
                                <div class="text-start">            
                                    <span class="d-block fw-bold fs-1 text-gray-800">{{ $pendingProperty }}</span>
                                </div>                    
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card card-flush h-xl-100" style="background-color: #FFBBCC">  
                            <div class="card-header flex-nowrap pt-5">
                                <h3 class="card-title align-items-start flex-column">            
                                    <span class="card-label fw-bold fs-4 text-gray-800">Approved Properties</span>
                                </h3>
                            </div>
                            <div class="card-body text-center pt-5">
                                <div class="text-start">            
                                    <span class="d-block fw-bold fs-1 text-gray-800">{{ $approvedProperty }}</span>
                                </div>                    
                            </div>
                        </div>
                    </div>

                    
                </div>
                <!--end::Row-->
            </div>
            <!--end::Col-->   
        </div>
        <!--end::Content container-->
    </div>
    <!--end::Content container-->
</div>



<!--begin::Vendors Javascript(used for this page only)-->
<script src="{{ asset('public/backend') }}/plugins/custom/datatables/datatables.bundle.js"></script>
<script src="{{ asset('public/backend') }}/plugins/custom/vis-timeline/vis-timeline.bundle.js"></script>
<!--end::Vendors Javascript-->

<!--begin::Custom Javascript(used for this page only)-->
<script src="{{ asset('public/backend') }}/js/widgets.bundle.js"></script>
<script src="{{ asset('public/backend') }}/js/custom/widgets.js"></script>
<script src="{{ asset('public/backend') }}/js/custom/apps/chat/chat.js"></script>
<script src="{{ asset('public/backend') }}/js/custom/utilities/modals/create-campaign.js"></script>
<script src="{{ asset('public/backend') }}/js/custom/utilities/modals/users-search.js"></script>
<!--end::Custom Javascript-->

@endsection