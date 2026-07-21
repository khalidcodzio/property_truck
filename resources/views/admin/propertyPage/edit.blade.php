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
                    <h3 class="fw-bold m-0">Edit Property Page</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminPropertyPage') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdatePropertyPage') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6 required">Title</label>
                                <input onkeyup="generateSlug(this, '#slug')" type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $propertyPage->title }}">
                                <span id="titleErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6 required">Slug</label>
                                <input id="slug" type="text" name="slug" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Slug" value="{{ $propertyPage->slug }}">
                                <span id="slugErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-12">
                                <label class="col-form-label fw-semibold fs-6">Description</label>
                                <textarea data-editor="true" data-height="300" id="description" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 editor" placeholder="Description">{{ isset($propertyPage->description)? $propertyPage->description:'' }}</textarea>
                                <span id="descriptionErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-12">                        
                                <label class="col-form-label fw-semibold fs-6">Select Property</label>
                                <select data-url="{{ route('getProperties') }}" id="properties" class="mb-2" name="properties[]" data-control="select2" data-hide-search="false" data-placeholder="Select Property" multiple>
                                    <option value="">Select Property</option>
                                </select>
                                <span id="propertiesErr" class="text-danger"></span>
                            </div>

                            <script>
                                const preloadedProperties = @json($propertyList); // already contains id, title, propertyId
                            </script>

                            <div class="col-lg-2">
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $propertyPage->status == 'active'? 'selected':'' }} value="active">Active</option>
                                    <option {{ $propertyPage->status == 'inactive'? 'selected':'' }} value="inactive">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">                        
                                <label class="col-form-label fw-semibold fs-6 required">Banner (1000*700)</label>
                                <div class="">
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="bannerDisplay" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ getImgNew($propertyPage->banner); }}')"></div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Thumbnail Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#banner'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span style="display:none;" id="bannerRemoveBtn" onclick="removeMedia({field: '#banner', multiple: false})" class="remove-image-btn btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Thumbnail Image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="banner" id="banner" value="{{ $propertyPage->banner }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="bannerErr" class="text-danger"></span>
                                </div>  
                            </div>

                        </div>

                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $propertyPage->id }}">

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
        function initializeTomSelect(selector, isAjax = false, preloadedOptions = []) {
            let $select = $(selector);
            let selectId = $select.attr("id"); // Get the ID
            let url = $select.data("url") || null; // Get data-url if present (for AJAX)

            let selectInstance = new TomSelect(selector, {
                valueField: 'id',
                labelField: 'propertyId',
                searchField: ['propertyId', 'title'],
                persist: false,
                create: false,
                preload: true,
                items: preloadedOptions.map(item => item.id),
                options: preloadedOptions,
                plugins: {
                    drag_drop: {}, // Enables drag-and-drop sorting
                    remove_button: { title: 'Remove' } // Adds remove button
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
                        //return `<div>${escape(item.text)}</div>`;
                        return `<div title="${escape(item.title)}">${escape(item.propertyId)}</div>`;
                    },
                    item: function (item, escape) {
                        //return `<div class="sortable-item">${escape(item.text)}</div>`;
                        return `<div class="sortable-item">${escape(item.propertyId)}</div>`;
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

        initializeTomSelect("#properties", true, preloadedProperties);
    </script>

    <!--begin::Custom Javascript(used for this page only)-->
    <script type="text/javascript">

        @if($editor)
            //ckeditor_initialize('', false);
            createCkeditor();
        @endif

        dataUrl = '{{ route("getAdminSolution") }}';
        defImage = '{{ asset("public/backend/media/svg/avatars/blank.svg") }}';
    </script>
    <script src="{{ asset('public/backend/js/admin/project.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection