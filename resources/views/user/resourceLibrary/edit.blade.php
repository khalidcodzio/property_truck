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
                    <h3 class="fw-bold m-0">Edit Resource</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminResourceLibrary') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateResourceLibrary') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">Title</label>
                                <input type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $resource->title }}">
                                <span id="title1Err" class="text-danger"></span>
                            </div>
                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $resource->isActive == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $resource->isActive == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>
                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">Thumbnail Image (106*106)</label>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="thumbnailImageDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ $thumbnailImage }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Thumbnail Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#thumbnailImage'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span id="thumbnailImageRemoveBtn" onclick="removeMedia({field: '#thumbnailImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="thumbnailImage" id="thumbnailImage" value="{{ $resource->thumbnail }}">
                                    </div>
                                    <div class="form-text">Allowed file types: png, jpeg, jpg.</div>
                                    <span id="thumbnailImageErr" class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">Media</label>
                                <a target="_blank" href="{{ $pdfUrl }}">Download</a>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="mediaDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ $pdfImage }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Media" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['pdf', 'png', 'jpg', 'jpeg'], field: '#media'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Media">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span id="pdfRemoveBtn" onclick="removeMedia({field: '#media', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Media">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="media" id="media" value="{{ $resource->pdf }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  PNG, JPG, JPEG & PDF.</div>
                                    <span id="mediaErr" class="text-danger"></span>
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $resource->id }}">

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
        dataUrl = '{{ route("getAdminNewsroom") }}';  
    </script>
    <script src="{{ asset('public/backend/js/admin/resourceLibrary.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection