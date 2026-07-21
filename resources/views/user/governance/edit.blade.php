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
                    <h3 class="fw-bold m-0">Edit Investor Tab</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminGovernance') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateGovernance') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6 required">Category</label>
                                <select class="form-select mb-2" name="category" data-control="select2" data-hide-search="true" data-placeholder="Select Category">
                                    <option value="">Select Category</option>
                                    @if(!empty($categoryList))
                                    @foreach($categoryList as $category)
                                    <option {{ $category->id == $governance->category? 'selected':'' }} value="{{ $category->id }}">{{ $category->title }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span id="categoryErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6 required">Page</label>
                                <select id="page" class="form-select mb-2" name="page" data-control="select2" data-hide-search="true" data-placeholder="Select Page">
                                    <option value="">Select Page</option>
                                    <option {{ $governance->page == 'committee'? 'selected':'' }} value="committee">Investor Committee</option>
                                    <option {{ $governance->page == 'meeting'? 'selected':'' }} value="meeting">Investor Pages</option>
                                    <option {{ $governance->page == 'contract'? 'selected':'' }} value="contract">Investor Contract</option>
                                </select>
                                <span id="pageErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6">Search a page</label>
                                <select data-allow-clear="true" data-url="{{ route('getAdminMeetingPdf') }}" id="search" class="form-select mb-2 select2-pdf" name="search" data-placeholder="Search for a page"></select>
                                <span id="searchErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">
                                <label class="col-form-label fw-semibold fs-6 required">Title</label>
                                <input type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $governance->title }}">
                                <span id="titleErr" class="text-danger"></span>
                            </div>
                            
                            <div class="col-lg-6">                    
                                <label class="col-form-label fw-semibold fs-6 required">Link</label>
                                <input id="link" type="text" name="link" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Link" value="{{ $governance->link }}">
                                <span id="linkErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">                    
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $governance->isActive == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $governance->isActive == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>
                        </div>
                        
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $governance->id }}">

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
        dataUrl = '{{ route("getAdminGovernance") }}';

        searchUrl = "{{ route('getAdminGovernancePage') }}";

        $(`#search`).select2({
            ajax: {
                url: searchUrl,
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        page: $("#page").val(),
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
            placeholder: 'Search for a page',
            templateResult: function (pdf) {
                return pdf.text; // Use `text` field for display in dropdown
            },
            templateSelection: function (pdf) {
                return pdf.text || pdf.id; // Use `text` field for selected item
            },
            multiple: false,
            closeOnSelect: false,
            sorter: function (data) {
                // Keep the options in their default order (no alphabetical sorting)
                return data;
            }
        }).on('select2:select', function (e) {
            var selectedValues = $(this).val(); // Get selected values (IDs)

            $("#link").val(selectedValues);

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
    <script src="{{ asset('public/backend/js/admin/governance.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection