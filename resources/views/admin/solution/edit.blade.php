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
</style>

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
    <div id="kt_app_content_container" class="app-container  container-fluid ">

        <div class="card mb-5 mb-xl-10">
            <div class="card-header border-0 cursor-pointer">
                
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">Edit Product</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminSolution') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateSolution') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            
                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">Category</label>
                                <select id="category" class="form-select mb-2" name="category" data-control="select2" data-hide-search="true" data-placeholder="Select Category">
                                    <option value="">Select Category</option>
                                    @if(!empty($categoryList))
                                    @foreach($categoryList as $category)
                                    <option {{ $category->id == $solution->category? 'selected':'' }} value="{{ $category->id }}">{{ $category->title }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span id="categoryErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6">Sub Category</label>
                                <select id="subCategory" class="form-select mb-2" name="subCategory" data-control="select2" data-hide-search="true" data-placeholder="Select Sub Category" data-allow-clear="true">
                                    <option value="">Select Sub Category</option>
                                    @if(!empty($subCategoryList))
                                    @foreach($subCategoryList as $subCategory)
                                    <option {{ $subCategory->id == $solution->subcategory? 'selected':'' }} value="{{ $subCategory->id }}">{{ $subCategory->title }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span id="subCategoryErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-lg-3 col-form-label fw-semibold fs-6 required">Title</label>
                                <input onkeyup="generateSlug(this, '#slug')" type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $solution->title }}">
                                <span id="titleErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-lg-3 col-form-label fw-semibold fs-6 required">Slug</label>
                                <input id="slug" type="text" name="slug" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Slug" value="{{ $solution->slug }}">
                                <span id="slugErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-12">
                                <label class="col-lg-3 col-form-label fw-semibold fs-6">Short Description</label>
                                <textarea data-editor="true" data-height="100" id="shortDescription" name="shortDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Short Description">{{ $solution->shortDescription }}</textarea>
                                <span id="shortDescriptionErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-12">
                                <label class="col-lg-3 col-form-label fw-semibold fs-6">Description</label>
                                <textarea data-editor="true" data-height="300" id="description" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 editor" placeholder="Description">{{ $solution->description }}</textarea>
                                <span id="descriptionErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-12">
                                <label class="col-form-label fw-semibold fs-6">Technical Specification</label>
                                <textarea data-editor="true" data-height="300" id="technicalSpecification" name="technicalSpecification" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 editor" placeholder="Technical Specification">{{ $solution->technicalSpecification }}</textarea>
                                <span id="technicalSpecificationErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-3">
                                <label class="col-form-label fw-semibold fs-6">Label</label>
                                <input id="label" type="text" name="label" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Label" value="{{ $solution->label }}">
                                <span id="labelErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-3">
                                <label class="col-form-label fw-semibold fs-6">Thickness</label>
                                <input id="thickness" type="text" name="thickness" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Thickness" value="{{ $solution->thickness }}">
                                <span id="thicknessErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6">SKU</label>
                                <input id="sku" type="text" name="sku" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="SKU" value="{{ $solution->sku }}">
                                <span id="skuErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6">Standards and Specification</label>
                                <input id="standardSpecification" type="text" name="standardSpecification" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Standards and Specification" value="{{ $solution->standardSpecification }}">
                                <span id="standardSpecificationErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6">Area of usage/application</label>
                                <input id="areaOfUsage" type="text" name="areaOfUsage" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Area of usage/application" value="{{ $solution->areaOfUsage }}">
                                <span id="areaOfUsageErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6">Brochure</label>
                                <input id="brochure" type="text" name="brochure" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Brochure" value="{{ $solution->brochure }}">
                                <span id="brochureErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6">Technical Data Sheet</label>
                                <input id="technicalDataSheet" type="text" name="technicalDataSheet" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Technical Data Sheet" value="{{ $solution->technicalDataSheet }}">
                                <span id="technicalDataSheetErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $solution->isActive == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $solution->isActive == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">
                                <label class="col-form-label fw-semibold fs-6 required">Thumbnail Image (380*374)</label>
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

                                        <input type="hidden" name="thumbnailImg" id="thumbnailImg" value="{{ $solution->thumbnail }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="thumbnailImgErr" class="text-danger"></span>
                                </div>   
                            </div>

                            <div class="col-lg-2">                        
                                <label class="col-form-label fw-semibold fs-6">Image 1 (380*374)</label>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="image1Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ $image1 }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Image 1" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#image1'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Image 1">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span style="{{ empty($solution->image1)? 'display:none':'' }}" id="image1RemoveBtn" onclick="removeMedia({field: '#image1', multiple: false})" class="remove-image-btn btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Image 1">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="image1" id="image1" value="{{ $solution->image1 }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="image1Err" class="text-danger"></span>
                                </div>  
                            </div>

                            <div class="col-lg-2">                        
                                <label class="col-form-label fw-semibold fs-6">Image 2 (380*374)</label>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="image2Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ $image2 }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Image 1" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#image2'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Image 1">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span style="{{ empty($solution->image2)? 'display:none':'' }}" id="image2RemoveBtn" onclick="removeMedia({field: '#image2', multiple: false})" class="remove-image-btn btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Image 1">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="image2" id="image2" value="{{ $solution->image2 }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="image2Err" class="text-danger"></span>
                                </div>  
                            </div>

                            <div class="col-lg-2">                        
                                <label class="col-form-label fw-semibold fs-6">Image 3 (380*374)</label>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="image3Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ $image3 }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Image 1" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#image3'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Image 1">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span style="{{ empty($solution->image3)? 'display:none':'' }}" id="image3RemoveBtn" onclick="removeMedia({field: '#image3', multiple: false})" class="remove-image-btn btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Image 1">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="image3" id="image3" value="{{ $solution->image3 }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="image3Err" class="text-danger"></span>
                                </div>  
                            </div>

                            <div class="col-lg-2">                        
                                <label class="col-form-label fw-semibold fs-6">Image 4 (380*374)</label>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="image4Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ $image4 }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Image 1" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#image4'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Image 1">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span style="{{ empty($solution->image4)? 'display:none':'' }}" id="image4RemoveBtn" onclick="removeMedia({field: '#image4', multiple: false})" class="remove-image-btn btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Image 1">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="image4" id="image4" value="{{ $solution->image4 }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="image4Err" class="text-danger"></span>
                                </div>  
                            </div>


                            <h2 class="mt-5 text-center">Features</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="featureStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($features->status) && $features->status == 1? 'selected':''; }} value="1">Active</option>
                                        <option {{ isset($features->status) && $features->status == 0? 'selected':''; }} value="0">Inactive</option>
                                    </select>
                                    <span id="featureStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="featureHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ isset($features->heading)? $features->heading:'' }}">
                                    <span id="featureHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Select Features</label>
                                    <select data-url="{{ route('getProductFeatures') }}" id="features" class="mb-2" name="features[]" data-control="select2" data-hide-search="false" data-placeholder="Select Feature" multiple>
                                        <option value="">Select Features</option>
                                        @if(!empty($featureList))
                                        @foreach($featureList as $fl)
                                        <option {{ (!empty($features) && in_array($fl->id, $features->features))? 'selected':'' }} value="{{ $fl->id }}">{{ $fl->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="featuresErr" class="text-danger"></span>
                                </div>

                            </div>
                            
                            <h2 class="mt-5 text-center">Benefits</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="benefitStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($benefits->status) && $benefits->status == 1? 'selected':''; }} value="1">Active</option>
                                        <option {{ isset($benefits->status) && $benefits->status == 0? 'selected':''; }} value="0">Inactive</option>
                                    </select>
                                    <span id="benefitStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="benefitHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ isset($benefits->heading)? $benefits->heading:'' }}">
                                    <span id="benefitHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Select Benefits</label>
                                    <select data-url="{{ route('getProductBenefits') }}" id="benefits" class="mb-2" name="benefits[]" data-control="select2" data-hide-search="false" data-placeholder="Select Benefits" multiple>
                                        <option value="">Select Benefits</option>
                                        @if(!empty($benefitList))
                                        @foreach($benefitList as $bl)
                                        <option {{ (!empty($benefits) && in_array($bl->id, $benefits->benefits))? 'selected':'' }} value="{{ $bl->id }}">{{ $bl->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="benefitsErr" class="text-danger"></span>
                                </div>

                            </div>

                            <h2 class="mt-5 text-center">Certifications</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="certificationStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($certifications->status) && $certifications->status == 1? 'selected':''; }} value="1">Active</option>
                                        <option {{ isset($certifications->status) && $certifications->status == 0? 'selected':''; }} value="0">Inactive</option>
                                    </select>
                                    <span id="certificationStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="certificationHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ isset($certifications->heading)? $certifications->heading:'' }}">
                                    <span id="certificationHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Select Certifications</label>
                                    <select data-url="{{ route('getProductCertification') }}" id="certifications" class="mb-2" name="certifications[]" data-control="select2" data-hide-search="false" data-placeholder="Select Certifications" multiple>
                                        <option value="">Select Certifications</option>
                                        @if(!empty($certificationList))
                                        @foreach($certificationList as $cl)
                                        <option {{ (!empty($certifications) && in_array($cl->id, $certifications->certifications))? 'selected':'' }} value="{{ $cl->id }}">{{ $cl->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="certificationsErr" class="text-danger"></span>
                                </div>

                            </div>

                            <h2 class="mt-5 text-center">FAQ</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="faqStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($faqs->status) && $faqs->status == 1? 'selected':''; }} value="1">Active</option>
                                        <option {{ isset($faqs->status) && $faqs->status == 0? 'selected':''; }} value="0">Inactive</option>
                                    </select>
                                    <span id="faqStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="faqHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ isset($faqs->heading)? $faqs->heading:'' }}">
                                    <span id="faqHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Select FAQ</label>
                                    <select data-url="{{ route('getProductFaq') }}" id="faqs" class="mb-2" name="faqs[]" data-control="select2" data-hide-search="false" data-placeholder="Select FAQ" multiple>
                                        <option value="">Select FAQ</option>
                                        @if(!empty($faqList))
                                        @foreach($faqList as $fl)
                                        <option {{ (!empty($faqs) && in_array($fl->id, $faqs->faqs))? 'selected':'' }} value="{{ $fl->id }}">{{ $fl->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="faqsErr" class="text-danger"></span>
                                </div>
                            </div>

                            <h2 class="mt-5 text-center">Video</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="videoStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($videos->status) && $videos->status == 1? 'selected':''; }} value="1">Active</option>
                                        <option {{ isset($videos->status) && $videos->status == 0? 'selected':''; }} value="0">Inactive</option>
                                    </select>
                                    <span id="videoStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="videoHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ isset($videos->heading)? $videos->heading:'' }}">
                                    <span id="videoHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Select Video</label>
                                    <select data-url="{{ route('getProductVideo') }}" id="video" class="mb-2" name="video[]" data-control="select2" data-hide-search="false" data-placeholder="Select Video" multiple>
                                        <option value="">Select Video</option>
                                        @if(!empty($videoList))
                                        @foreach($videoList as $vl)
                                        <option {{ (!empty($videos) && in_array($vl->id, $videos->videos))? 'selected':'' }} value="{{ $vl->id }}">{{ $vl->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="videoErr" class="text-danger"></span>
                                </div>
                            </div>

                            <h3 class="fw-bold mt-10 text-center">Meta Data</h3>

                            <div class="row section-row">   

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Meta Robots</label>
                                    <input type="text" name="metaRobots" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Meta Robots" value="{{ $metaData->metaRobots ?? 'index, follow' }}">
                                    <span id="metaRobotsErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Meta Title</label>
                                    <input type="text" name="metaTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Meta Title" value="{{ $metaData->metaTitle ?? null }}">
                                    <span id="metaTitleErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Meta Description</label>
                                    <textarea rows="2" type="text" name="metaDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Meta Description">{{ $metaData->metaDescription ?? null }}</textarea>
                                    <span id="metaDescriptionErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6">Canonical Url</label>
                                    <input type="text" name="canonicalUrl" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Canonical Url" value="{{ $metaData->canonicalUrl ?? null }}">
                                    <span id="canonicalUrlErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6">Og Title</label>
                                    <input type="text" name="ogTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Og Title" value="{{ $metaData->ogTitle ?? null }}">
                                    <span id="ogTitleErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Og Description</label>
                                    <textarea rows="2" type="text" name="ogDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Og Description">{{ $metaData->ogDescription ?? null }}</textarea>
                                    <span id="ogDescriptionErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6">Og Url</label>
                                    <input type="text" name="ogUrl" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Og Url" value="{{ $metaData->ogUrl ?? null }}">
                                    <span id="ogUrlErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6">Twitter Title</label>
                                    <input type="text" name="twitterTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Twitter Title" value="{{ $metaData->twitterTitle ?? null }}">
                                    <span id="twitterTitleErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Twitter Description</label>
                                    <textarea rows="2" type="text" name="twitterDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Twitter Description">{{ $metaData->twitterDescription ?? null }}</textarea>
                                    <span id="twitterDescriptionErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Schema Data</label>
                                    <textarea rows="6" type="text" name="schemaData" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Schema Data">{{ $metaData->schemaData ?? null }}</textarea>
                                    <span id="schemaDataErr" class="text-danger"></span>
                                </div>
                                
                                <div class="col-lg-2">                        
                                    <label class="col-form-label fw-semibold fs-6">Og Image</label>
                                    <div>
                                        <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                            <div id="ogImageDisplay" class="image-input-wrapper w-125px h-125px"
                                                @if(isset($metaData->ogImage))
                                                    style="background-image: url('{{ getImg($metaData->ogImage) }}')"
                                                @else
                                                    style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
                                                @endif>
                                            </div>
                                            
                                            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change og image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#ogImage'})">
                                                <i class="ki-outline ki-pencil fs-7"></i>
                                            </label>

                                            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel og image">
                                                <i class="ki-outline ki-cross fs-2"></i>                            
                                            </span>

                                            <span style="{{ !isset($metaData->ogImage)? 'display:none':'' }}" id="ogImageRemoveBtn" onclick="removeMedia({field: '#ogImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove og image">
                                                <i class="ki-outline ki-cross fs-2"></i>                            
                                            </span>

                                            <input type="hidden" name="ogImage" id="ogImage" value="{{ $metaData->ogImage ?? null }}">
                                        </div>
                                        <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                        <span id="ogImageErr" class="text-danger"></span>
                                    </div>
                                </div>

                                <div class="col-lg-2">                        
                                    <label class="col-form-label fw-semibold fs-6">Twitter Image</label>
                                    <div>
                                        <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                            <div id="twitterImageDisplay" class="image-input-wrapper w-125px h-125px"
                                                @if(isset($metaData->twitterImage))
                                                    style="background-image: url('{{ getImg($metaData->twitterImage) }}')"
                                                @else
                                                    style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
                                                @endif>
                                            </div>
                                            
                                            <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change twitter image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#twitterImage'})">
                                                <i class="ki-outline ki-pencil fs-7"></i>
                                            </label>

                                            <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel twitter image">
                                                <i class="ki-outline ki-cross fs-2"></i>                            
                                            </span>

                                            <span style="{{ !isset($metaData->twitterImage)? 'display:none':'' }}" id="twitterImageRemoveBtn" onclick="removeMedia({field: '#twitterImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove twitter image">
                                                <i class="ki-outline ki-cross fs-2"></i>                            
                                            </span>

                                            <input type="hidden" name="twitterImage" id="twitterImage" value="{{ $metaData->twitterImage ?? null }}">
                                        </div>
                                        <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                        <span id="twitterImageErr" class="text-danger"></span>
                                    </div>
                                </div>

                                <input type="hidden" name="module" value="solution">
                                <input type="hidden" name="contentId" value="{{ $solution->id ?? null }}">

                            </div>

                        </div>
                        
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $solution->id }}">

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

        initializeTomSelect("#features", true);
        initializeTomSelect("#benefits", true);
        initializeTomSelect("#certifications", true);
        initializeTomSelect("#faqs", true);
        initializeTomSelect("#video", true);
    </script>

    <!--begin::Custom Javascript(used for this page only)-->
    <script type="text/javascript">
        
        @if($editor)
            //ckeditor_initialize('', false);
            createCkeditor();
        @endif

        dataUrl = '{{ route("getAdminSolution") }}'; 

        $("#category").change(function(event) {
            category = $(this).val();
            url = "{{ route('getSubCategory') }}";

            $.ajax({
                url: url,
                type: 'POST',
                dataType: 'json',
                data: {
                    category: category,            
                },
                beforeSend: function() {
                    
                },
                success: function (res) {
                    console.log(res);
                    if (res.error == true) {
                        if (res.eType == 'field') {
                            $.each(res.errors, function(index, val) {
                                //$("#"+index+"Err").html(val);
                                toastr.error(val);
                            });
                        } else {
                            toastr.error(res.msg);
                        }
                    } else {
                        $("#subCategory").html(res.subCategoryOptions);
                    }
                },
                error: function (xhr, status, error) {
                    // Handle any errors that occur during the request.
                    var errorMessage = xhr.responseJSON;
                    toastr.error(errorMessage.message);
                }
            });

        }); 
    </script>
    <script src="{{ asset('public/backend/js/admin/solution.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection