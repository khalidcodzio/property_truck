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
                    <h3 class="fw-bold m-0">Edit Banner</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminBanner') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateBanner') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            <div class="col-lg-12">                        
                                <label class="col-form-label fw-semibold fs-6 required">Banner Title</label>
                                <input type="text" name="bannerTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Banner Title" value="{{ $banner->title }}">
                                <span id="bannerTitleErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-12">                        
                                <label class="col-form-label fw-semibold fs-6">Description</label>
                                <textarea id="description" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 editor" placeholder="Description">{{ $banner->description ?? null }}</textarea>
                                <span id="descriptionErr" class="text-danger"></span>
                            </div>  

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6">Button Name</label>
                                <input type="text" name="buttonName" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Button Name" value="{{ $banner->buttonName }}">
                                <span id="buttonNameErr" class="text-danger"></span>
                            </div>  

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6">Button URL</label>
                                <input type="text" name="buttonUrl" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Button URL" value="{{ $banner->buttonUrl }}">
                                <span id="buttonUrlErr" class="text-danger"></span>
                            </div> 

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6 required">Page</label>
                                <select class="form-select mb-2" name="page" data-control="select2" data-hide-search="true" data-placeholder="Select Page">
                                    <option value="">Select Page</option>
                                    <option {{ $banner->page == 'home'? 'selected':'' }} value="home">Home</option>
                                    <option {{ $banner->page == 'about'? 'selected':'' }} value="about">About</option>
                                </select>
                                <span id="pageErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $banner->isActive == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $banner->isActive == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-3">
                                <label class="col-form-label fw-semibold required fs-6">Banner Image (1920*800)</label>   
                                <div class="col-lg-9">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="bannerImgDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ $bannerImg }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change banner image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#bannerImg'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel banner image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span style="{{ $banner->bannerImage? '':'display:none;'; }}" id="bannerImgRemoveBtn" onclick="removeMedia({field: '#bannerImg', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove banner image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="bannerImg" id="bannerImg" value="{{ $banner->bannerImage }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="bannerImgErr" class="text-danger"></span>
                                </div>                                  
                            </div>

                            <div class="col-lg-3">
                                <label class="col-form-label fw-semibold required fs-6">Mobile Banner Image (480*541)</label>   
                                <div class="col-lg-9">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="mobileBannerImgDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ $mobileBannerImg }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change banner image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#mobileBannerImg'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel banner image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span style="{{ $banner->bannerImage? '':'display:none;'; }}" id="mobileBannerImgRemoveBtn" onclick="removeMedia({field: '#mobileBannerImg', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove banner image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="mobileBannerImg" id="mobileBannerImg" value="{{ $banner->mobileBannerImage }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="mobileBannerImgErr" class="text-danger"></span>
                                </div>                                  
                            </div>

                        </div>
                        
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $banner->id }}">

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
        dataUrl = '{{ route("getAdminBanner") }}';
    </script>
    <script src="{{ asset('public/backend/js/admin/banner.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection