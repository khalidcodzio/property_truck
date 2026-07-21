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
                    <h3 class="fw-bold m-0">Edit Category</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminSolutionCategory') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateSolutionCategory') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">Title</label>
                                <input onkeyup="generateSlug(this, '#slug')" type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $category->title }}">
                                <span id="title1Err" class="text-danger"></span>
                            </div>
                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">Slug</label>
                                <input id="slug" type="text" name="slug" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Slug" value="{{ $category->slug }}">
                                <span id="slugErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6">External Link</label>
                                <input type="text" name="externalLink" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="External Link" value="{{ $category->externalLink ?? null }}">
                                <span id="externalLinkErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">Display Order</label>
                                <input type="number" min="1" name="displayOrder" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Display Order" value="{{ $category->displayOrder ?? 1 }}">
                                <span id="displayOrderErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-12">                        
                                <label class="col-form-label fw-semibold fs-6">Short Description</label>
                                <textarea data-editor="true" data-height="100" id="shortDescription" name="shortDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Short Description">{{ $category->shortDescription }}</textarea>
                                <span id="shortDescriptionErr" class="text-danger"></span>
                            </div>
                            <div class="col-lg-12">                        
                                <label class="col-form-label fw-semibold fs-6">Description</label>
                                <textarea data-editor="true" data-height="100" id="description" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 editor" placeholder="Description">{{ $category->description }}</textarea>
                                <span id="descriptionErr" class="text-danger"></span>
                            </div>
                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $category->isActive == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $category->isActive == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>
                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6 required">Display on Homepage</label>
                                <select class="form-select mb-2" name="homepage" data-control="select2" data-hide-search="true" data-placeholder="Select Homepage">
                                    <option value="">Select Status</option>
                                    <option {{ $category->homepage == 0? 'selected':'' }} value="0">No</option>
                                    <option {{ $category->homepage == 1? 'selected':'' }} value="1">Yes</option>
                                </select>
                                <span id="homepageErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">                        
                                <label class="col-form-label fw-semibold fs-6 required">Homepage Image (480*462)</label>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="homepageImageDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ $homepageImage }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Homepage Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#homepageImage'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Homepage Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span id="homepageImageRemoveBtn" onclick="removeMedia({field: '#homepageImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Homepage Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="homepageImage" id="homepageImage" value="{{ $category->homepageImage }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="homepageImageErr" class="text-danger"></span>
                                </div>
                            </div>

                            <div class="col-lg-2">                        
                                <label class="col-form-label fw-semibold fs-6 required">Mobile Image (412*275)</label>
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

                                        <input type="hidden" name="thumbnailImg" id="thumbnailImg" value="{{ $category->thumbnail }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="thumbnailImgErr" class="text-danger"></span>
                                </div>
                            </div>
                            <div class="col-lg-2">                        
                                <label class="col-form-label fw-semibold fs-6 required">Banner Image (1920*800)</label>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="bannerImageDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ $bannerImage }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Thumbnail Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#bannerImage'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span id="bannerImageRemoveBtn" onclick="removeMedia({field: '#bannerImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="bannerImage" id="bannerImage" value="{{ $category->bannerImage }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="bannerImageErr" class="text-danger"></span>
                                </div>
                            </div>

                            <h2 class="mt-5 text-center">BirlaNu Promise</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="promiseStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($promise->status) && $promise->status == 1? 'selected':'' }} selected value="1">Active</option>
                                        <option {{ isset($promise->status) && $promise->status == 0? 'selected':'' }} value="0">Inactive</option>
                                    </select>
                                    <span id="promiseStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="promiseHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $promise->heading ?? null }}">
                                    <span id="promiseHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Description</label>
                                    <textarea rows="6" type="text" name="promiseDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $promise->description ?? null }}</textarea>
                                    <span id="promiseDescriptionErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Video</label>
                                    <textarea rows="6" type="text" name="promiseVideo" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Video">{{ $promise->video ?? null }}</textarea>
                                    <span id="promiseVideoErr" class="text-danger"></span>
                                </div>

                            </div>

                            <h2 class="mt-5 text-center">Advantage</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="advantageStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($advantage->status) && $advantage->status == 1? 'selected':'' }} selected value="1">Active</option>
                                        <option {{ isset($advantage->status) && $advantage->status == 0? 'selected':'' }} value="0">Inactive</option>
                                    </select>
                                    <span id="advantageStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="advantageHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $advantage->heading ?? null }}">
                                    <span id="advantageHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Select Advantages</label>
                                    <select data-url="{{ route('getAdminSolutionAdvantage') }}" id="advantages" class="mb-2" name="advantages[]" data-hide-search="false" data-placeholder="Select Advantages" data-allow-clear="true" multiple>
                                        <option value="">Select Advantages</option>
                                        @if(!empty($advantageList))
                                        @foreach($advantageList as $adv)
                                        <option {{ (!empty($advantage) && in_array($adv->id, $advantage->advantages))? 'selected':'' }} value="{{ $adv->id }}">{{ $adv->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="advantagesErr" class="text-danger"></span>
                                </div>

                            </div>

                            <h2 class="mt-5 text-center">Projects</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="projectStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option value="">Select Status</option>
                                        <option {{ isset($projects->status) && $projects->status == 1? 'selected':'' }} selected value="1">Active</option>
                                        <option {{ isset($projects->status) && $projects->status == 0? 'selected':'' }} value="0">Inactive</option>
                                    </select>
                                    <span id="projectStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="projectHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $projects->heading ?? null }}">
                                    <span id="projectHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Select Projects</label>
                                    <select data-url="{{ route('getAdminSolutionProject') }}" id="projects" class="mb-2" name="projects[]" data-hide-search="false" data-placeholder="Select Projects" data-allow-clear="true" multiple>
                                        <option value="">Select Projects</option>
                                        @if(!empty($projectList))
                                        @foreach($projectList as $proj)
                                        <option {{ (!empty($projects) && in_array($proj->id, $projects->projects))? 'selected':'' }} value="{{ $proj->id }}">{{ $proj->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="projectsErr" class="text-danger"></span>
                                </div>

                            </div>

                            <h2 class="mt-5 text-center">Testimonials</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="testimonialStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option {{ isset($testimonials->status) && $testimonials->status == 1? 'selected':'' }} selected value="1">Active</option>
                                        <option {{ isset($testimonials->status) && $testimonials->status == 0? 'selected':'' }} value="0">Inactive</option>
                                    </select>
                                    <span id="testimonialStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="testimonialHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $testimonials->heading ?? null }}">
                                    <span id="testimonialHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Select Testimonials</label>
                                    <select data-url="{{ route('getAdminSolutionTestimonial') }}" id="testimonials" class="mb-2" name="testimonials[]" data-hide-search="true" data-placeholder="Select Testimonials" data-allow-clear="true" multiple>
                                        @if(!empty($testimonialList))
                                        @foreach($testimonialList as $testim)
                                        <option {{ (!empty($testimonials) && in_array($testim->id, $testimonials->testimonials))? 'selected':'' }} value="{{ $testim->id }}">{{ $testim->name }} ({{ ucwords($testim->type) }})</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="testimonialsErr" class="text-danger"></span>
                                </div>

                            </div>

                            <h2 class="mt-5 text-center">Clients</h2>

                            <div class="row section-row">

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                    <select class="form-select mb-2" name="clientStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                        <option {{ isset($clients->status) && $clients->status == 1? 'selected':'' }} selected value="1">Active</option>
                                        <option {{ isset($clients->status) && $clients->status == 0? 'selected':'' }} value="0">Inactive</option>
                                    </select>
                                    <span id="clientStatusErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-6">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                    <input type="text" name="clientHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $clients->heading ?? null }}">
                                    <span id="clientHeadingErr" class="text-danger"></span>
                                </div>

                                <div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6 required">Select Clients</label>
                                    <select data-url="{{ route('getAdminSolutionClient') }}" id="clients" class="mb-2" name="clients[]" data-hide-search="false" data-placeholder="Select Clients" data-allow-clear="true" multiple>
                                        @if(!empty($clientList))
                                        @foreach($clientList as $cl)
                                        <option {{ (!empty($clients) && in_array($cl->id, $clients->clients))? 'selected':'' }} value="{{ $cl->id }}">{{ $cl->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="clientsErr" class="text-danger"></span>
                                </div>

                            </div>

                            <h2 class="mt-5 text-center">Meta Data</h2>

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

                                <input type="hidden" name="module" value="solutionCategory">
                                <input type="hidden" name="contentId" value="{{ $category->id ?? null }}">
                            </div>

                        </div>
                        
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $category->id }}">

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

        initializeTomSelect("#advantages", true);
        initializeTomSelect("#projects", true);
        initializeTomSelect("#testimonials", true);
        initializeTomSelect("#clients", true);
    </script>

    <!--begin::Custom Javascript(used for this page only)-->
    <script type="text/javascript">

        @if($editor)
            //ckeditor_initialize('', false);
            createCkeditor();
        @endif

        dataUrl = '{{ route("getAdminSolution") }}';
    </script>
    
    <script src="{{ asset('public/backend/js/admin/solution.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection