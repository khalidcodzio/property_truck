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
                    <h3 class="fw-bold m-0">Edit Investor Contact</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminInvestorContact') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateInvestorContact') }}">
                    <div class="card-body border-top p-9">
                        
                        <div class="row mb-6">
                                
                            <div class="col-lg-6 mb-2">                    
                                <label class="fw-semibold fs-6 required">Title</label>
                                <input onkeyup="generateSlug(this, '#slug')" type="text" name="title" class="form-control form-control-lg form-control-solid mb-2 mb-lg-0" placeholder="Title" value="{{ $investorContact->title }}">
                                <span id="titleErr" class="text-danger"></span>                
                            </div>

                            <div class="col-lg-6 mb-2">                    
                                <label class="fw-semibold fs-6 required">Slug</label>
                                <input id="slug" type="text" name="slug" class="form-control form-control-lg form-control-solid mb-2 mb-lg-0" placeholder="Slug" value="{{ $investorContact->slug }}">
                                <span id="slugErr" class="text-danger"></span>                
                            </div>

                            <div class="col-lg-6 mb-2">
                                <label class="fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $investorContact->isActive? 'selected':'' }} value="1">Active</option>
                                    <option {{ !$investorContact->isActive? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>

                            <h3 class="text-center mb-3 mt-3">Section 1</h3>

                            <div class="row section-row">

                                <div id="meeting-0" class="row border">                    
                                    <div class="col-lg-6">                        
                                        <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                        <input type="text" name="section1Heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $section1->heading ?? null }}">
                                        <span id="section1HeadingErr" class="text-danger"></span>
                                    </div>

                                    <div class="col-lg-6">
                                        <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                        <select class="form-select mb-2" name="section1Status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                            <option value="">Select Status</option>
                                            <option {{ $section1->status? 'selected':'' }} value="1">Active</option>
                                            <option {{ !$section1->status? 'selected':'' }} value="0">Inactive</option>
                                        </select>
                                        <span id="section1StatusErr" class="text-danger"></span>
                                    </div>
                                    @php
                                        $investors = [];

                                        if(isset($section1->investors)) {
                                            $investors = getInvestor($section1->investors);
                                        }
                                    @endphp
                                    <div class="col-lg-12">                        
                                        <label class="col-form-label fw-semibold fs-6 required">Investors</label>
                                        <select multiple data-url="{{ route('getAdminContactInvestor') }}" id="section1Investors" class="form-select mb-2 select2-pdf" name="section1Investors[]" data-placeholder="Search for a investors">
                                            @if(!empty($investors))
                                                @foreach($investors as $investor)
                                                    <option selected value="{{ $investor->id }}">{{ $investor->name }} ({{ $investor->designation }})</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <span id="section1InvestorsErr" class="text-danger"></span>
                                    </div>
                                </div>

                            </div>

                            <h3 class="text-center mb-3 mt-3">Section 2</h3>

                            <div class="row section-row">

                                <div id="meeting-0" class="row border">                    
                                    <div class="col-lg-12">                        
                                        <label class="col-form-label fw-semibold fs-6 required">Left Description</label>
                                        <textarea data-editor="true" data-height="200" name="section2LeftDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Left Description">{{ $section2->left->description ?? null }}</textarea>
                                        <span id="section2LeftDescriptionErr" class="text-danger"></span>
                                    </div>

                                    <div class="col-lg-12">                        
                                        <label class="col-form-label fw-semibold fs-6 required">Right Title</label>
                                        <textarea data-editor="true" data-height="100" type="text" name="section2RightTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Right Title">{{ $section2->right->title ?? null }}</textarea>
                                        <span id="section2RightTitleErr" class="text-danger"></span>
                                    </div>

                                    <div class="col-lg-12">                        
                                        <label class="col-form-label fw-semibold fs-6 required">Right Address</label>
                                        <input type="text" name="section2RightAddress" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Right Address" value="{{ $section2->right->address ?? null }}" />
                                        <span id="section2RightAddressErr" class="text-danger"></span>
                                    </div>

                                    <div class="col-lg-12">                        
                                        <label class="col-form-label fw-semibold fs-6 required">Right Phone Number</label>
                                        <input type="text" name="section2RightPhoneNumber" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Right Phone Number" value="{{ $section2->right->phone ?? null }}" />
                                        <span id="section2RightPhoneNumberErr" class="text-danger"></span>
                                    </div>

                                    <div class="col-lg-12">                        
                                        <label class="col-form-label fw-semibold fs-6 required">Right Email</label>
                                        <input type="text" name="section2RightEmail" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Right Email" value="{{ $section2->right->email ?? null }}" />
                                        <span id="section2RightEmailErr" class="text-danger"></span>
                                    </div>

                                    <div class="col-lg-6">
                                        <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                        <select class="form-select mb-2" name="section2Status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                            <option value="">Select Status</option>
                                            <option {{ $section2->status? 'selected':'' }} value="1">Active</option>
                                            <option {{ !$section2->status? 'selected':'' }} value="0">Inactive</option>
                                        </select>
                                        <span id="section2StatusErr" class="text-danger"></span>
                                    </div>
                                    
                                </div>

                            </div>

                            <h3 class="text-center mb-3 mt-3">Section 3</h3>

                            <div class="row section-row">

                                <div id="meeting-0" class="row border">                    
                                    <div class="col-lg-6">                        
                                        <label class="col-form-label fw-semibold fs-6 required">Heading</label>
                                        <input type="text" name="section3Heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $section3->heading ?? null }}">
                                        <span id="section3HeadingErr" class="text-danger"></span>
                                    </div>

                                    <div class="col-lg-6">
                                        <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                        <select class="form-select mb-2" name="section3Status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                            <option value="">Select Status</option>
                                            <option {{ $section3->status? 'selected':'' }} value="1">Active</option>
                                            <option {{ !$section3->status? 'selected':'' }} value="0">Inactive</option>
                                        </select>
                                        <span id="section3StatusErr" class="text-danger"></span>
                                    </div>
                                    @php
                                        $investors = [];

                                        if(isset($section3->investors)) {
                                            $investors = getInvestor($section3->investors);
                                        }
                                    @endphp
                                    <div class="col-lg-12">                        
                                        <label class="col-form-label fw-semibold fs-6 required">Investors</label>
                                        <select multiple data-url="{{ route('getAdminContactInvestor') }}" id="section3Investors" class="form-select mb-2 select2-pdf" name="section3Investors[]" data-placeholder="Search for a investors">
                                            @if(!empty($investors))
                                                @foreach($investors as $investor)
                                                    <option selected value="{{ $investor->id }}">{{ $investor->name }} ({{ $investor->designation }})</option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <span id="section3InvestorsErr" class="text-danger"></span>
                                    </div>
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

                                <input type="hidden" name="module" value="investorContact">
                                <input type="hidden" name="contentId" value="{{ $investorContact->id ?? null }}">
                            </div> 

                        </div>

                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $investorContact->id }}">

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
        dataUrl = '{{ route("getAdminInvestorContact") }}';  

        @if($editor)
            //ckeditor_initialize('', false);
            createCkeditor();
        @endif

        investorUrl = "{{ route('getAdminContactInvestor') }}";

        $(`#section1Investors`).select2({
            ajax: {
                url: investorUrl,
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        term: params.term // Pass the search term
                    };
                },
                processResults: function (data) {
                    if (!data.error) {
                        return {
                            results: data.results // Map `results` key from server response
                        };
                    }
                    return { results: [] };
                }
            },
            minimumInputLength: 1,
            placeholder: 'Search for a pdf',
            templateResult: function (pdf) {
                return pdf.text; // Use `text` field for display in dropdown
            },
            templateSelection: function (pdf) {
                return pdf.text || pdf.id; // Use `text` field for selected item
            },
            multiple: true,
            closeOnSelect: false,
            sorter: function (data) {
                // Keep the options in their default order (no alphabetical sorting)
                return data;
            }
        }).on('select2:select', function (e) {
            var selectedValues = $(this).val(); // Get selected values (IDs)

            // Ensure selected items are displayed in the order they were selected
            var selectedOptions = $(this).find('option').toArray();
            selectedOptions = selectedOptions.filter(option => selectedValues.includes(option.value));

            // Ensure that only the selected options are added at the top (in the order they were selected)
            var remainingOptions = $(this).find('option').toArray().filter(option => !selectedValues.includes(option.value));

            // Rebuild the options to ensure selected options come first
            var sortedOptions = [...selectedOptions, ...remainingOptions];

            $(this).empty().append(sortedOptions);
        });

        $(`#section3Investors`).select2({
            ajax: {
                url: investorUrl,
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        term: params.term // Pass the search term
                    };
                },
                processResults: function (data) {
                    if (!data.error) {
                        return {
                            results: data.results // Map `results` key from server response
                        };
                    }
                    return { results: [] };
                }
            },
            minimumInputLength: 1,
            placeholder: 'Search for a pdf',
            templateResult: function (pdf) {
                return pdf.text; // Use `text` field for display in dropdown
            },
            templateSelection: function (pdf) {
                return pdf.text || pdf.id; // Use `text` field for selected item
            },
            multiple: true,
            closeOnSelect: false,
            sorter: function (data) {
                // Keep the options in their default order (no alphabetical sorting)
                return data;
            }
        }).on('select2:select', function (e) {
            var selectedValues = $(this).val(); // Get selected values (IDs)

            // Ensure selected items are displayed in the order they were selected
            var selectedOptions = $(this).find('option').toArray();
            selectedOptions = selectedOptions.filter(option => selectedValues.includes(option.value));

            // Ensure that only the selected options are added at the top (in the order they were selected)
            var remainingOptions = $(this).find('option').toArray().filter(option => !selectedValues.includes(option.value));

            // Rebuild the options to ensure selected options come first
            var sortedOptions = [...selectedOptions, ...remainingOptions];

            $(this).empty().append(sortedOptions);
        });
    </script>
    <script src="{{ asset('public/backend/js/admin/investorContact.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection