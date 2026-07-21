@extends('admin.vwAdminMaster')

@section('content')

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
                    <h3 class="fw-bold m-0">Edit Page</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminPage') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdatePage') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            <div class="col-lg-6">
                                <label class="col-lg-3 col-form-label fw-semibold fs-6 required">Title</label>
                                <input onkeyup="generateSlug(this, '#slug')" type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $page->title }}">
                                <span id="titleErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-lg-3 col-form-label fw-semibold fs-6 required">Slug</label>
                                <input id="slug" type="text" name="slug" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Slug" value="{{ $page->slug }}">
                                <span id="slugErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-12">
                                <label class="col-lg-3 col-form-label fw-semibold fs-6">Description</label>
                                <textarea data-editor="true" data-height="300" id="description" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 editor" placeholder="Description">{{ $page->description }}</textarea>
                                <span id="descriptionErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $page->isActive == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $page->isActive == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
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

                                <input type="hidden" name="module" value="page">
                                <input type="hidden" name="contentId" value="{{ $page->id ?? null }}">

                            </div>

                        </div>
                        
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $page->id }}">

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
        
        @if($editor)
            //ckeditor_initialize('', false);
            createCkeditor();
        @endif

        dataUrl = '{{ route("getAdminPage") }}'; 
    </script>
    <script src="{{ asset('public/backend/js/admin/page.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection