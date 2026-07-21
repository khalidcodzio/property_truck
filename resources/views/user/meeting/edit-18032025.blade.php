@extends('admin.vwAdminMaster')

@section('content')

<style type="text/css">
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

    function initializeSelect2(meetingId) {
        $(`#meetingPdf${meetingId}`).select2({
            ajax: {
                url: pdfUrl,
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        term: params.term,
                        meetingId: $("#meetingId").val(),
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
                                    <div id="meeting-{{ $cs }}" class="row mb-6 border">   
                    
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
                                            <select multiple data-url="{{ route('getAdminMeetingPdf') }}" id="meetingPdf{{ $cs }}" class="form-select mb-2 select2-pdf" name="meetingPdf[{{ $cs }}][]" data-placeholder="Search for a pdf" data-allow-clear="true">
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
                                        initializeSelect2({{ $cs }});
                                    </script>
                                    @php $cs++; @endphp
                                    @endforeach
                                    @else
                                    <div id="meeting-0" class="row mb-6 border">                    
                                        <div class="col-lg-12">                        
                                            <label class="col-form-label fw-semibold fs-6">Section Heading</label>
                                            <input type="text" name="meetingName[0]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Section Heading" value="">
                                            <span id="meetingName_0Err" class="text-danger"></span>
                                        </div>
                                        <div class="col-lg-12">                        
                                            <label class="col-form-label fw-semibold fs-6">Pdf</label>
                                            <select multiple data-url="{{ route('getAdminMeetingPdf') }}" id="meetingPdf0" class="form-select mb-2 select2-pdf" name="meetingPdf[0][]" data-placeholder="Search for a pdf" data-allow-clear="true">
                                            </select>
                                            <span id="meetingPdf_0Err" class="text-danger"></span>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                
                                <button id="addMoreMeetingBtn" onclick="addMoreMeeting(this)" type="button" class="btn btn-primary btn-sm">Add More</button>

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

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

    <!--begin::Custom Javascript(used for this page only)-->
    <script type="text/javascript">
        dataUrl = '{{ route("getAdminMeeting") }}';

        const addMoreMeeting = () => {
            let totalMeeting = $("#meeting-div").children().length;
            let newMeeting = (totalMeeting+1)-1;

            $("#meeting-div").append(`
                <div id="meeting-${newMeeting}" class="row mb-6 border">   
                    
                    <a onclick="removeMeeting('${newMeeting}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-meeting"></span></a>

                    <div class="col-lg-12">                        
                        <label class="col-form-label fw-semibold fs-6">Section Heading</label>
                        <input type="text" name="meetingName[${newMeeting}]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Section Heading" value="">
                        <span id="meetingName_${newMeeting}Err" class="text-danger"></span>
                    </div>
                    <div class="col-lg-12">                        
                        <label class="col-form-label fw-semibold fs-6">Pdf</label>
                        <select multiple data-url="{{ route('getAdminMeetingPdf') }}" id="meetingPdf${newMeeting}" class="form-select mb-2 select2-pdf" name="meetingPdf[${newMeeting}][]" data-placeholder="Search for a pdf" data-allow-clear="true"></select>
                        <span id="meetingPdf_${newMeeting}Err" class="text-danger"></span>
                    </div>
                </div>
            `);

            // Re-initialize select2 for the new meeting select element
            initializeSelect2(newMeeting);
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
        initializeSelect2(0)
    </script>
    <script src="{{ asset('public/backend/js/admin/meeting.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection