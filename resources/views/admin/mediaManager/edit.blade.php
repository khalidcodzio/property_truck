@extends('admin.vwAdminMaster')

@section('content')

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
    <div id="kt_app_content_container" class="app-container  container-fluid ">

        <div class="card mb-5 mb-xl-10">
            <div class="card-header border-0 cursor-pointer">
                
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">Edit Media</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminMedia') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminMediaDoUpdate') }}" enctype="multipart/form-data">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            
                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">File Name</label>
                                <input type="text" name="fileName" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="fileName" value="{{ $media->original_name }}">
                                <span id="fileNameErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">New Media</label>
                                <input type="file" name="newMedia" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Ned Media">
                                <span id="newMediaErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <input type="hidden" name="id" value="{{ $media->id }}">
                                <a target="_blank" href="{{ url('public/storage/'.$media->path) }}">View Media</a>
                            </div>

                        </div>

                        
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $media->id }}">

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
        uploadUrl = '{{ route("adminMediaDoUpload") }}';
        dataUrl = '{{ route("adminGetMedia") }}';
    </script>
    <script src="{{ asset('public/backend/js/admin/media.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection