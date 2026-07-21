@extends('admin.vwAdminMaster')

@section('content')

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
    <div id="kt_app_content_container" class="app-container  container-fluid ">

        <div class="card mb-5 mb-xl-10">
            <div class="card-header border-0 cursor-pointer">
                
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">Edit Website Users</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminWebsiteUsers') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateWebsiteUsers') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6 required">Name</label>
                                <input type="text" name="name" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Name" value="{{ $user->name }}">
                                <span id="nameErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6 required">Email</label>
                                <input type="text" name="email" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Email" value="{{ $user->email }}">
                                <span id="emailErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6 required">Phone</label>
                                <input type="text" name="phone" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Phone" value="{{ $user->phone }}">
                                <span id="phoneErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Password" value="">
                                <span id="passwordErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6 required">User Type</label>
                                <select class="form-select mb-2" name="userType" data-control="select2" data-hide-search="true" data-placeholder="Select User Type">
                                    <option value="">Select User Type</option>
                                    <option {{ $user->userType == 'owner'? 'selected':'' }} selected value="owner">Owner</option>
                                    <option {{ $user->userType == 'agent'? 'selected':'' }} value="agent">Agent</option>
                                </select>
                                <span id="userTypeErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $user->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $user->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>

                        </div>
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $user->id }}">

                        <button type="submit" class="btn btn-primary" id="kt_form_update_submit">
                            <span class="indicator-label">Submit</span>
                            <span class="indicator-progress">
                                Please wait...    
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>            
                </form>
            </div>
        </div>

    </div>
</div>

    <!--begin::Custom Javascript(used for this page only)-->
    <script type="text/javascript">
        dataUrl = '{{ route("getAdminWebsiteUsers") }}';        
    </script>
    <script src="{{ asset('public/backend/js/admin/websiteUsers.js') }}?v={{ env('ASSET_VERSION') }}"></script>
    <!-- <script src="{{ asset('public/backend') }}/js/custom/account/settings/profile-details.js"></script>
    <script src="{{ asset('public/backend') }}/js/custom/account/settings/deactivate-account.js"></script>
    <script src="{{ asset('public/backend') }}/js/custom/pages/user-profile/general.js"></script>
    <script src="{{ asset('public/backend') }}/js/custom/utilities/modals/two-factor-authentication.js"></script> -->
    <!--end::Custom Javascript-->

@endsection