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

    /* Style for draggable sections */
    .meeting-section-container {
        padding: 15px;
        border: 1px solid #ddd;
        background: #fff;
        margin-bottom: 10px;
        cursor: grab;
    }

    .meeting-section-container:hover {
        background: #f9f9f9;
    }

    .highlight {
        padding: unset !important;
    }

    .border {
        padding: 10px;
    }

    #meeting-div .row {
        position: relative;
    }

    .section-row {
        border: 1px solid gray;
        border-radius: 10px;
        padding: 2rem 1rem;
        width: 98%;
        margin: auto;
    }

    #journey-div > div{
        position:relative;
    }

    #addMoreMeetingBtn {
        display: inline-block;
        width: fit-content;
    }

    .remove-meeting{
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

<script type="text/javascript">
    pdfUrl = "{{ route('getAdminMeetingPdf') }}";

    // function initializeTomSelect(meetingId) {
    //     let pdfUrl = $(`#meetingPdf${meetingId}`).data('url');

    //     new TomSelect(`#meetingPdf${meetingId}`, {
    //         valueField: 'id',
    //         labelField: 'text',
    //         searchField: 'text',
    //         persist: false,
    //         create: false,
    //         preload: false,
    //         plugins: {
    //             drag_drop: {} // Enables drag-and-drop sorting
    //         },
    //         load: function (query, callback) {
    //             if (!query.length) return callback();
                
    //             $.ajax({
    //                 url: pdfUrl,
    //                 dataType: 'json',
    //                 delay: 250,
    //                 data: { term: query, meetingId: $("#meetingId").val() },
    //                 success: function (response) {
    //                     if (!response.error) {
    //                         callback(response.results); // Pass results to Tom Select
    //                     } else {
    //                         callback([]);
    //                     }
    //                 },
    //                 error: function () {
    //                     callback([]);
    //                 }
    //             });
    //         },
    //         render: {
    //             option: function (item, escape) {
    //                 return `<div>${escape(item.text)}</div>`;
    //             },
    //             item: function (item, escape) {
    //                 return `<div>${escape(item.text)}</div>`;
    //             }
    //         },
    //         maxItems: null, // Allows multiple selections
    //         plugins: {
    //             remove_button: { title: 'Remove this item' }
    //         },
    //         onItemAdd: function () {
    //             let selectElement = this;
    //             setTimeout(() => {
    //                 let selectedItems = selectElement.items;
    //                 let selectedOptions = selectedItems.map(id => selectElement.options[id]);

    //                 // Clear and re-add options in selected order
    //                 selectElement.clearOptions();
    //                 selectedOptions.forEach(option => selectElement.addOption(option));
    //                 selectedItems.forEach(id => selectElement.addItem(id));
    //             }, 10);
    //         }
    //     });
    // }

    function initializeTomSelect(meetingId) {
        let pdfUrl = $(`#meetingPdf${meetingId}`).data('url');

        new TomSelect(`#meetingPdf${meetingId}`, {
            valueField: 'id',
            labelField: 'text',
            searchField: 'text',
            persist: false,
            create: false,
            preload: false,
            plugins: {
                drag_drop: {}, // Enables drag-and-drop sorting
                remove_button: { title: 'Remove this item' } // Keeps remove option
            },
            load: function (query, callback) {
                if (!query.length) return callback();
                
                $.ajax({
                    url: pdfUrl,
                    dataType: 'json',
                    delay: 250,
                    data: { term: query, meetingId: $("#meetingId").val() },
                    success: function (response) {
                        if (!response.error) {
                            callback(response.results); // Load PDF list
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
            maxItems: null, // Allows multiple selections
            onChange: function () {
                let selectedOrder = this.items;
                console.log("Sorted Order:", selectedOrder); // Debugging
            }
        });
    }
</script>

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
    <div id="kt_app_content_container" class="app-container  container-fluid ">

        <div class="card mb-5 mb-xl-10">
            <div class="card-header border-0 cursor-pointer">
                
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">Edit Page</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminMeeting') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateMeeting') }}">
                    <div class="card-body border-top p-9">
                        
                        <div class="row mb-6">
                            <div class="col-lg-6 mb-2">                    
                                <label class="fw-semibold fs-6 required">Page Heading</label>
                                <input onkeyup="generateSlug(this, '#slug')" type="text" name="title" class="form-control form-control-lg form-control-solid mb-2 mb-lg-0" placeholder="Page Heading" value="{{ $meeting->title ?? null }}">
                                <span id="titleErr" class="text-danger"></span>                
                            </div>

                            <div class="col-lg-6 mb-2">
                                <label class="fw-semibold fs-6 required">Slug</label>
                                <input id="slug" type="text" name="slug" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Slug" value="{{ $meeting->slug ?? null }}">
                                <span id="slugErr" class="text-danger"></span>            
                            </div>

                            <div class="col-lg-6 mb-2">
                                <label class="fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ ($meeting->isActive)? 'selected':'' }} value="1">Active</option>
                                    <option {{ (!$meeting->isActive)? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>

                            <div class="row section-row">

                                <div id="meeting-div" class="">
                                    @if(!empty($meetings))
                                    @php $cs=0; @endphp
                                    @foreach($meetings as $meet)
                                    @php
                                        $selPdfList = getPdf($meet->pdfs);
                                    @endphp
                                    <div id="meeting-{{ $cs }}" class="row mb-6 border meeting-section-container">   
                    
                                        @if($cs != 0)
                                            <a onclick="removeMeeting('{{ $cs }}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-meeting"></span></a>
                                        @endif

                                        <div class="col-lg-12">                        
                                            <label class="col-form-label fw-semibold fs-6">Section Heading</label>
                                            <input type="text" name="meetingName[{{ $cs }}]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Section Heading" value="{{ $meet->name }}">
                                            <span id="meetingName_{{ $cs }}Err" class="text-danger"></span>
                                        </div>
                                        <div class="col-lg-12">
                                            <label class="col-form-label fw-semibold fs-6">Pdf</label>
                                            <select multiple data-url="{{ route('getAdminMeetingPdf') }}" id="meetingPdf{{ $cs }}" 
                                                class="mb-2 tom-select" name="meetingPdf[{{ $cs }}][]" 
                                                data-placeholder="Search for a pdf" data-allow-clear="true">
                                                @if(!empty($selPdfList))
                                                    @foreach($selPdfList as $selPdf)
                                                        <option selected value="{{ $selPdf->id }}">{{ $selPdf->title }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                            <span id="meetingPdf_{{ $cs }}Err" class="text-danger"></span>
                                        </div>
                                    </div>
                                    <script type="text/javascript">
                                        initializeTomSelect({{ $cs }});
                                    </script>
                                    @php $cs++; @endphp
                                    @endforeach
                                    @else
                                    <div id="meeting-0" class="row mb-6 border meeting-section-container">                    
                                        <div class="col-lg-12">                        
                                            <label class="col-form-label fw-semibold fs-6">Section Heading</label>
                                            <input type="text" name="meetingName[0]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Section Heading" value="">
                                            <span id="meetingName_0Err" class="text-danger"></span>
                                        </div>
                                        <div class="col-lg-12">
                                            <label class="col-form-label fw-semibold fs-6">Pdf</label>
                                            <select multiple data-url="{{ route('getAdminMeetingPdf') }}" id="meetingPdf0" 
                                                class="mb-2 tom-select" name="meetingPdf[0][]" 
                                                data-placeholder="Search for a pdf" data-allow-clear="true">
                                            </select>
                                            <span id="meetingPdf_0Err" class="text-danger"></span>
                                        </div>

                                    </div>
                                    @endif
                                </div>
                                
                                <button id="addMoreMeetingBtn" onclick="addMoreMeeting(this)" type="button" class="btn btn-primary btn-sm">Add More</button>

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

                                <input type="hidden" name="module" value="investorPdfPage">
                                <input type="hidden" name="contentId" value="{{ $meeting->id ?? null }}">
                            </div>

                        </div>

                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input id="meetingId" type="hidden" name="id" value="{{ $meeting->id }}">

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
        $("#meeting-div").sortable({
            //handle: ".meeting-section-container", // Make the entire div draggable
            placeholder: "ui-state-highlight",
            update: function(event, ui) {
                console.log("Updated order:", $("#meeting-div").sortable("toArray"));
            }
        });
    </script>

    <!--begin::Custom Javascript(used for this page only)-->
    <script type="text/javascript">
        dataUrl = '{{ route("getAdminMeeting") }}';

        const addMoreMeeting = () => {
            let totalMeeting = $("#meeting-div").children().length;
            let newMeeting = (totalMeeting+1)-1;

            $("#meeting-div").append(`
                <div id="meeting-${newMeeting}" class="row mb-6 border meeting-section-container">   
                    
                    <a onclick="removeMeeting('${newMeeting}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-meeting"></span></a>

                    <div class="col-lg-12">                        
                        <label class="col-form-label fw-semibold fs-6">Section Heading</label>
                        <input type="text" name="meetingName[${newMeeting}]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Section Heading" value="">
                        <span id="meetingName_${newMeeting}Err" class="text-danger"></span>
                    </div>
                    <div class="col-lg-12">                        
                        <label class="col-form-label fw-semibold fs-6">Pdf</label>
                        <select multiple data-url="{{ route('getAdminMeetingPdf') }}" id="meetingPdf${newMeeting}" 
                            class="mb-2 tom-select" name="meetingPdf[${newMeeting}][]" 
                            data-placeholder="Search for a pdf" data-allow-clear="true"></select>
                        <span id="meetingPdf_${newMeeting}Err" class="text-danger"></span>
                    </div>
                </div>
            `);

            // Re-initialize select2 for the new meeting select element
            initializeTomSelect(newMeeting);
        }

        const removeMeeting = (id) => {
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
                   let totalMeeting = $("#meeting-div").children().length;
                    if (totalMeeting > 1) {
                        $("#meeting-"+id).remove();
                    } else {
                        toastr.error("Sorry, deleting all is not possible.");
                    }                    
                }
            }));
        }

        // Initialize select2 when the page loads
        initializeTomSelect(0)
    </script>

    

    <script src="{{ asset('public/backend/js/admin/meeting.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection