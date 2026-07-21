@extends('admin.vwAdminMaster')

@section('content')

<style type="text/css">
    main {
      position: relative;
      width: 100%;
      min-height: 100vh;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    #sortable {
      position: relative;
      display: flex;
      flex-direction: row;
      align-items: center;
      justify-content: left;
      width: 80%;
      height: 200px;
/*      margin: 0 10%;*/
    }
    #sortable .draggable {
      width: 200px;
      height: 200px;
      cursor: grab;
      display: flex;
      align-items: center;
      justify-content: left;
      font-size: 72px;
      margin: 0 5px;
      color: #fff;
    }
    #sortable .black {
      background: black;
    }
</style>

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
    <div id="kt_app_content_container" class="app-container  container-fluid ">

        <div class="card mb-5 mb-xl-10">
            <div class="card-header border-0 cursor-pointer">
                
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">Edit Investor</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminInvestor') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateInvestor') }}">
                    <div class="card-body border-top p-9">
                        
                        <div class="row mb-6">
                            <div class="col-lg-6 mb-2">                    
                                <label class="fw-semibold fs-6 required">Name</label>
                                <input type="text" name="name" class="form-control form-control-lg form-control-solid mb-2 mb-lg-0" placeholder="Name" value="{{ $investor->name ?? null }}">
                                <span id="nameErr" class="text-danger"></span>                
                            </div>

                            <div class="col-lg-6 mb-2">
                                <label class="fw-semibold fs-6">Designation</label>
                                <input id="designation" type="text" name="designation" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Designation" value="{{ $investor->designation ?? null }}">
                                <span id="designationErr" class="text-danger"></span>            
                            </div>

                            <div class="col-lg-12 mb-2">
                                <label class="fw-semibold fs-6 required">Address</label>
                                <textarea id="address" name="address" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Address">{{ $investor->address ?? null }}</textarea>
                                <span id="addressErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6 mb-2">
                                <label class="fw-semibold fs-6 required">Phone 1</label>
                                <input id="phone1" type="text" name="phone1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Phone 1" value="{{ $investor->phone1 ?? null }}">
                                <span id="phone1Err" class="text-danger"></span>            
                            </div>

                            <div class="col-lg-6 mb-2">
                                <label class="fw-semibold fs-6">Phone 2</label>
                                <input id="phone2" type="text" name="phone2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Phone 2" value="{{ $investor->phone2 ?? null }}">
                                <span id="phone2Err" class="text-danger"></span>            
                            </div>

                            <div class="col-lg-6 mb-2">
                                <label class="fw-semibold fs-6 required">Email 1</label>
                                <input id="email1" type="text" name="email1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Phone 1" value="{{ $investor->email1 ?? null }}">
                                <span id="email1Err" class="text-danger"></span>            
                            </div>

                            <div class="col-lg-6 mb-2">
                                <label class="fw-semibold fs-6">Email 2</label>
                                <input id="email2" type="text" name="email2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Phone 2" value="{{ $investor->email2 ?? null }}">
                                <span id="email2Err" class="text-danger"></span>            
                            </div>

                            <div class="col-lg-6 mb-2">
                                <label class="fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ ($investor->isActive)? 'selected':'' }} value="1">Active</option>
                                    <option {{ (!$investor->isActive)? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2 mb-2">                        
                                <label class="col-form-label fw-semibold fs-6 required">Thumbnail Image (176*206)</label>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="thumbnailImgDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ $thumbnailImg }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Thumbnail Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#thumbnailImg'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span id="thumbnailImgRemoveBtn" onclick="removeMedia({field: '#thumbnailImg', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="thumbnailImg" id="thumbnailImg" value="{{ $investor->thumbnail }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="thumbnailImgErr" class="text-danger"></span>
                                </div>  
                            </div>

                        </div>

                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $investor->id }}">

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

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

    <!--begin::Custom Javascript(used for this page only)-->
    <script type="text/javascript">
        dataUrl = '{{ route("getAdminInvestor") }}';  
    </script>
    <script src="{{ asset('public/backend/js/admin/investor.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection