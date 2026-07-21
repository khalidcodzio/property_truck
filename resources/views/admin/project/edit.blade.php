@extends('admin.vwAdminMaster')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

<style type="text/css">

    .highlight {
        padding: unset !important;
    }

    .border {
        padding: 10px;
    }

    .section-row {
        border: 1px solid gray;
        border-radius: 10px;
        padding: 2rem 1rem;
        width: 98%;
        margin: auto;
    }
    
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


    #stories-div > div{
        position:relative;
    }

    #journey-div > div{
        position:relative;
    }

    #team-div > div{
        position:relative;
    }

    #addMoreJourneyBtn, #addMoreTeamBtn {
        display: inline-block;
        width: fit-content;
    }

    .remove-recent-awards{
        width: 38px;
        height: 38px;
        position: absolute;
         background: #fff; 
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
        color: red;
        border: 1px solid red;
        border-radius: 100%;
        right: -14px;
        top: -14px;
    }

    .remove-customer-stories {
        width: 38px;
        height: 38px;
        position: absolute;
         background: #fff; 
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
        color: red;
        border: 1px solid red;
        border-radius: 100%;
        right: -14px;
        top: -14px;
    }

    #stories-div {
        justify-content: space-between;
        display: grid;
        grid-template-columns: 22.5% 22.5% 22.5% 22.5%;
        gap: 2%;
    }

    .stories-inner-div {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .stories-inner-sub-div {
        display: block;
        text-align: center;
        margin: 16px 0;
    }
</style>

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
    <div id="kt_app_content_container" class="app-container container-fluid ">

        <div class="card mb-5 mb-xl-10">
            <div class="card-header border-0 cursor-pointer">
                
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">Edit Project</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminProject') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateProject') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6 required">Title</label>
                                <input onkeyup="generateSlug(this, '#slug')" type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $project->title }}">
                                <span id="titleErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6 required">Slug</label>
                                <input id="slug" type="text" name="slug" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Slug" value="{{ $project->slug }}">
                                <span id="slugErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-4">
                                <label class="col-form-label fw-semibold fs-6 required">Location</label>
                                <input id="slug" type="text" name="location" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Location" value="{{ $project->location }}">
                                <span id="locationErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">
                                <label class="col-form-label fw-semibold fs-6 required">Price</label>
                                <input id="slug" type="text" name="price" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Price" value="{{ $project->price }}">
                                <span id="priceErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">
                                <label class="col-form-label fw-semibold fs-6 required">Area</label>
                                <input id="slug" type="text" name="area" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Area" value="{{ $project->area }}">
                                <span id="areaErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">
                                <label class="col-form-label fw-semibold fs-6 required">Yield Ratio</label>
                                <input id="slug" type="text" name="yieldRatio" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Yield Ratio" value="{{ $project->yieldRatio }}">
                                <span id="yieldRatioErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">
                                <label class="col-form-label fw-semibold fs-6 required">Property Type</label>
                                <input id="slug" type="text" name="propertyType" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Property Type" value="{{ $project->propertyType }}">
                                <span id="propertyTypeErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">
                                <label class="col-form-label fw-semibold fs-6 required">Completion Date</label>
                                <input id="slug" type="text" name="completionDate" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Completion Date" value="{{ $project->completionDate }}">
                                <span id="completionDateErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $project->status == 'active'? 'selected':'' }} value="active">Active</option>
                                    <option {{ $project->status == 'inactive'? 'selected':'' }} value="inactive">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">
                                <label class="col-form-label fw-semibold fs-6 required">Display on Home</label>
                                <select class="form-select mb-2" name="displayOnHome" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $project->displayOnHome == 1? 'selected':'' }} value="1">Yes</option>
                                    <option {{ $project->displayOnHome == 0? 'selected':'' }} value="0">No</option>
                                </select>
                                <span id="displayOnHomeErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">                        
                                <label class="col-form-label fw-semibold fs-6 required">Builder Logo (150*135)</label>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="builderLogoDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ getImgNew($project->builderLogo); }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Thumbnail Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#builderLogo'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span style="display:none;" id="builderLogoRemoveBtn" onclick="removeMedia({field: '#builderLogo', multiple: false})" class="remove-image-btn btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="builderLogo" id="builderLogo" value="{{ $project->builderLogo }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="builderLogoErr" class="text-danger"></span>
                                </div>  
                            </div>

                            <div class="col-lg-2">                        
                                <label class="col-form-label fw-semibold fs-6 required">Footer Image (640*555)</label>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="footerImageDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ getImgNew($project->footerImage); }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Thumbnail Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#footerImage'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span style="display:none;" id="footerImageRemoveBtn" onclick="removeMedia({field: '#footerImage', multiple: false})" class="remove-image-btn btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="footerImage" id="footerImage" value="{{ $project->footerImage }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="footerImageErr" class="text-danger"></span>
                                </div>  
                            </div>

                            <div class="col-lg-2">                        
                                <label class="col-form-label fw-semibold fs-6 required">Home Banner (1000*700)</label>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="homeBannerDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ getImgNew($project->homeBanner); }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Thumbnail Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#homeBanner'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span style="display:none;" id="homeBannerRemoveBtn" onclick="removeMedia({field: '#homeBanner', multiple: false})" class="remove-image-btn btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="homeBanner" id="homeBanner" value="{{ $project->homeBanner }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="homeBannerErr" class="text-danger"></span>
                                </div>  
                            </div>

                            <h2 class="mt-5 text-center">About</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="aboutStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($aboutSection->status) && $aboutSection->status == 1? 'selected':''; }} value="1">Active</option>
                                        <option {{ isset($aboutSection->status) && $aboutSection->status == 0? 'selected':''; }} value="0">Inactive</option>
                                    </select>
                                    <span id="aboutStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="aboutHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ isset($aboutSection->heading)? $aboutSection->heading:'' }}">
                                    <span id="aboutHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">
                                    <label class="col-form-label fw-semibold fs-6">Description</label>
                                    <textarea data-editor="true" data-height="300" id="aboutDescription" name="aboutDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 editor" placeholder="Description">{{ isset($aboutSection->description)? $aboutSection->description:'' }}</textarea>
                                    <span id="aboutDescriptionErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-2">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Image</label>
                                    <div class="">
                                        <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                            <div id="aboutImageDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ isset($aboutSection->image)? getImgNew($aboutSection->image):asset('public/backend/media/svg/avatars/blank.svg') }}')"></div>
                                            
                                            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Brochure" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#aboutImage'})">
                                                <i class="ki-outline ki-pencil fs-7"></i>
                                            </label>

                                            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Brochure">
                                                <i class="ki-outline ki-cross fs-2"></i>                            
                                            </span>

                                            <span style="display:none;" id="aboutImageRemoveBtn" onclick="removeMedia({field: '#aboutImage', multiple: false})" class="remove-image-btn btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Brochure">
                                                <i class="ki-outline ki-cross fs-2"></i>                            
                                            </span>

                                            <input type="hidden" name="aboutImage" id="aboutImage" value="{{ $aboutSection->image }}">
                                        </div>
                                        <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                        <span id="aboutImageErr" class="text-danger"></span>
                                    </div>  
                                </div>

                                <div class="col-lg-2">                        
                                    <label class="col-form-label fw-semibold fs-6">Brochure</label>
                                    <div class="">
                                        <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                            <div id="aboutBrochureDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ isset($aboutSection->brochure)? getImgNew($aboutSection->brochure):asset('public/backend/media/svg/avatars/blank.svg') }}')"></div>
                                            
                                            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Brochure" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg', 'pdf'], field: '#aboutBrochure'})">
                                                <i class="ki-outline ki-pencil fs-7"></i>
                                            </label>

                                            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Brochure">
                                                <i class="ki-outline ki-cross fs-2"></i>                            
                                            </span>

                                            <span style="display:none;" id="aboutBrochureRemoveBtn" onclick="removeMedia({field: '#aboutBrochure', multiple: false})" class="remove-image-btn btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Brochure">
                                                <i class="ki-outline ki-cross fs-2"></i>                            
                                            </span>

                                            <input type="hidden" name="aboutBrochure" id="aboutBrochure" value="{{ $aboutSection->brochure ?? null }}">
                                        </div>
                                        <div class="form-text">Allowed file types:  pdf, png, jpg, jpeg.</div>
                                        <span id="aboutBrochureErr" class="text-danger"></span>
                                    </div>  
                                </div>

                                <div class="col-lg-2">                        
                                    <label class="col-form-label fw-semibold fs-6">Floor Plan</label>
                                    <div class="">
                                        <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                            <div id="floorPlanDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ isset($aboutSection->floorPlan)? getImgNew($aboutSection->floorPlan):asset('public/backend/media/svg/avatars/blank.svg') }}')"></div>
                                            
                                            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Floor Plan" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg', 'pdf'], field: '#floorPlan'})">
                                                <i class="ki-outline ki-pencil fs-7"></i>
                                            </label>

                                            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Floor Plan">
                                                <i class="ki-outline ki-cross fs-2"></i>                            
                                            </span>

                                            <span style="display:none;" id="floorPlanRemoveBtn" onclick="removeMedia({field: '#floorPlan', multiple: false})" class="remove-image-btn btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Floor Plan">
                                                <i class="ki-outline ki-cross fs-2"></i>                            
                                            </span>

                                            <input type="hidden" name="floorPlan" id="floorPlan" value="{{ $aboutSection->floorPlan ?? null }}">
                                        </div>
                                        <div class="form-text">Allowed file types:  pdf, png, jpg, jpeg.</div>
                                        <span id="floorPlanErr" class="text-danger"></span>
                                    </div>  
                                </div>

                            </div>

                            <h2 class="mt-5 text-center">Amenities</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="amenityStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($amenitySection->status) && $amenitySection->status == 1? 'selected':''; }} value="1">Active</option>
                                        <option {{ isset($amenitySection->status) && $amenitySection->status == 0? 'selected':''; }} value="0">Inactive</option>
                                    </select>
                                    <span id="amenityStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="amenityHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $amenitySection->heading ?? null }}">
                                    <span id="amenityHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Description</label>
                                    <input type="text" name="amenityDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $amenitySection->description ?? null }}">
                                    <span id="amenityDescriptionErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Select Amenities</label>
                                    <select data-url="{{ route('getProductAmenities') }}" id="amenities" class="mb-2" name="amenities[]" data-control="select2" data-hide-search="false" data-placeholder="Select Amenity" multiple>
                                        <option value="">Select Benefits</option>
                                        @if(!empty($amenityList))
                                            @foreach($amenityList as $amenityL)
                                                <option selected value="{{ $amenityL->id }}">{{ $amenityL->title }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    <span id="amenitiesErr" class="text-danger"></span>
                                </div>

                            </div>

                            <h2 class="mt-5 text-center">Location</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="locationStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($locationSection->status) && $locationSection->status == 1? 'selected':''; }} value="1">Active</option>
                                        <option {{ isset($locationSection->status) && $locationSection->status == 0? 'selected':''; }} value="0">Inactive</option>
                                    </select>
                                    <span id="locationStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="locationHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $locationSection->heading ?? null }}">
                                    <span id="locationHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Map</label>
                                    <input type="text" name="locationMap" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Map" value="{{ $locationSection->map ?? null }}">
                                    <span id="locationMapErr" class="text-danger"></span>
                                </div>

                            </div>

                            <h2 class="mt-5 text-center">Video</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="videoStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($videoSection->status) && $videoSection->status == 1? 'selected':''; }} value="1">Active</option>
                                        <option {{ isset($videoSection->status) && $videoSection->status == 0? 'selected':''; }} value="0">Inactive</option>
                                    </select>
                                    <span id="videoStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="videoHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $videoSection->heading ?? null }}">
                                    <span id="videoHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">
                                    <label class="col-form-label fw-semibold fs-6">Description</label>
                                    <textarea data-editor="true" data-height="300" id="videoDescription" name="videoDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 editor" placeholder="Description">{{ $videoSection->description ?? null }}</textarea>
                                    <span id="videoDescriptionErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Video</label>
                                    <input type="text" name="video" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Video" value="{{  $videoSection->video ?? null }}">
                                    <span id="videoErr" class="text-danger"></span>
                                </div>

                                
                            </div>

                            <h2 class="mt-5 text-center">Gallery</h2>

                            <div class="row section-row">

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="galleryStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($gallerySection->status) && $gallerySection->status == 1? 'selected':''; }} value="1">Active</option>
                                        <option {{ isset($gallerySection->status) && $gallerySection->status == 0? 'selected':''; }} value="0">Inactive</option>
                                    </select>
                                    <span id="galleryStatusErr" class="text-danger"></span>
                                </div>

                                <div id="stories-div">
                                    @if(!empty($gallerySection->images))
                                    @php $cs=0; @endphp
                                    @foreach($gallerySection->images as $image)
                                    <div id="award-{{ $cs }}" class="mb-6 border">
                                        <a onclick="removeRecentAwards('{{ $cs }}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-recent-awards"></span></a>
                                        <div class="stories-inner-div">                        
                                            <label class="col-form-label fw-semibold fs-6 required">Image (760*389)</label>
                                            <div class="stories-inner-sub-div">
                                                <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                                    <div id="galleryImage{{ $cs }}Display" class="image-input-wrapper w-125px h-125px"
                                                        @if(isset($image))
                                                            style="background-image: url('{{ getImg($image) }}')"
                                                        @else
                                                            style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
                                                        @endif>
                                                    </div>
                                                    
                                                    <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#galleryImage{{ $cs }}'})">
                                                        <i class="ki-outline ki-pencil fs-7"></i>
                                                    </label>

                                                    <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Image">
                                                        <i class="ki-outline ki-cross fs-2"></i>                            
                                                    </span>

                                                    <span style="{{ !isset($image)? 'display:none':'' }}" id="galleryImage{{ $cs }}RemoveBtn" onclick="removeMedia({field: '#galleryImage{{ $cs }}', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Image" >
                                                        <i class="ki-outline ki-cross fs-2"></i>                            
                                                    </span>

                                                    <input type="hidden" name="galleryImage[]" id="galleryImage{{ $cs }}" value="{{ $image ?? null }}">
                                                </div>
                                                <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                                <span id="galleryImage_{{ $cs }}Err" class="text-danger"></span>
                                            </div>
                                        </div>
                                    </div>
                                    @php $cs++; @endphp
                                    @endforeach
                                    @else
                                    <div id="award-0" class="mb-6 border">
                                        <div class="stories-inner-div">                        
                                            <label class="col-form-label fw-semibold fs-6 required">Image (760*389)</label>
                                            <div class="stories-inner-sub-div">
                                                <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                                    <div id="galleryImage0Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')">
                                                    </div>
                                                    
                                                    <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#galleryImage0'})">
                                                        <i class="ki-outline ki-pencil fs-7"></i>
                                                    </label>

                                                    <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Image">
                                                        <i class="ki-outline ki-cross fs-2"></i>                            
                                                    </span>

                                                    <span style="display:none" id="galleryImage0RemoveBtn" onclick="removeMedia({field: '#galleryImage0', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Image" >
                                                        <i class="ki-outline ki-cross fs-2"></i>                            
                                                    </span>

                                                    <input type="hidden" name="galleryImage[]" id="galleryImage0" value="">
                                                </div>
                                                <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                                <span id="galleryImage_0Err" class="text-danger"></span>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <button style="width: fit-content;" onclick="addMoreStories(this)" type="button" class="btn btn-primary btn-sm">Add More</button>
                                
                            </div>

                        </div>

                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $project->id }}">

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
    
    <!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script> -->

    <script type="text/javascript">
        function initializeTomSelect(selector, isAjax = false) {
            let $select = $(selector);
            let selectId = $select.attr("id"); // Get the ID
            let url = $select.data("url") || null; // Get data-url if present (for AJAX)

            let selectInstance = new TomSelect(selector, {
                valueField: 'id',
                labelField: 'text',
                searchField: 'text',
                persist: false,
                create: false,
                preload: false,
                plugins: {
                    drag_drop: {}, // Enables drag-and-drop sorting
                    remove_button: { title: 'Remove this item' } // Adds remove button
                },
                load: function (query, callback) {
                    if (!isAjax || !url) return callback(); // Skip AJAX if not needed

                    $.ajax({
                        url: url,
                        dataType: 'json',
                        delay: 250,
                        data: { term: query },
                        success: function (response) {
                            if (!response.error) {
                                callback(response.results);
                            } else {
                                callback([]);
                            }
                        },
                        error: function () {
                            callback([]);
                        }
                    });
                },
                render: {
                    option: function (item, escape) {
                        return `<div>${escape(item.text)}</div>`;
                    },
                    item: function (item, escape) {
                        return `<div class="sortable-item">${escape(item.text)}</div>`;
                    }
                },
                maxItems: null, // Allow multiple selections
            });

            // **Enable jQuery UI sorting**
            $(`#${selectId}-ts-control`).sortable({
                update: function () {
                    let sortedValues = $(this).children('.ts-item').map(function () {
                        return $(this).attr('data-value'); // Get sorted IDs
                    }).get();
                    selectInstance.setValue(sortedValues); // Update the order
                }
            });
        }

        initializeTomSelect("#amenities", true);
    </script>

    <!--begin::Custom Javascript(used for this page only)-->
    <script type="text/javascript">

        const addMoreStories = (event) => {
            let totalGalleryImages = $("#stories-div").children().length;
            let newGalleryImage = (totalGalleryImages+1)-1;

            $("#stories-div").append(`
                <div id="award-${newGalleryImage}" class="mb-6 border">   
                    
                    <a onclick="removeRecentAwards('${newGalleryImage}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-recent-awards"></span></a>

                    <div class="stories-inner-div">                        
                        <label class="col-form-label fw-semibold fs-6">Image (760*389)</label>
                        <div class="stories-inner-sub-div">
                            <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                <div id="galleryImage${newGalleryImage}Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')">
                                </div>
                                
                                <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#galleryImage${newGalleryImage}'})">
                                    <i class="ki-outline ki-pencil fs-7"></i>
                                </label>

                                <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Image">
                                    <i class="ki-outline ki-cross fs-2"></i>                            
                                </span>

                                <span style="display:none" id="galleryImage${newGalleryImage}RemoveBtn" onclick="removeMedia({field: '#galleryImage${newGalleryImage}', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Image" >
                                    <i class="ki-outline ki-cross fs-2"></i>                            
                                </span>

                                <input type="hidden" name="galleryImage[]" id="galleryImage${newGalleryImage}" value="">
                            </div>
                            <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                            <span id="galleryImage_${newGalleryImage}Err" class="text-danger"></span>
                        </div>
                    </div>
                </div>
            `);

        }

        const removeRecentAwards = (id) => {

            swal.fire({
                title: "Are you sure?",
                text: "Would you like to delete",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: "No, cancel",
            }).then((res => {
                if (res.isConfirmed) {
                   let totalGalleryImages = $("#stories-div").children().length;
                    if (totalGalleryImages > 1) {
                        $("#award-"+id).remove();
                    } else {
                        toastr.error("Sorry, deleting all images is not possible.");
                    }                    
                }
            }));
        }

        @if($editor)
            //ckeditor_initialize('', false);
            createCkeditor();
        @endif

        dataUrl = '{{ route("getAdminSolution") }}';
        defImage = '{{ asset("public/backend/media/svg/avatars/blank.svg") }}';
    </script>
    <script src="{{ asset('public/backend/js/admin/project.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection