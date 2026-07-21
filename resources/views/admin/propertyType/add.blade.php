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
    <div id="kt_app_content_container" class="app-container container-fluid ">

        <div class="card mb-5 mb-xl-10">
            <div class="card-header border-0 cursor-pointer">
                
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">Add Property Type</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminPropertyType') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form" class="form" action="{{ route('adminDoAddPropertyType') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6 required">Listing Type</label>
                                <select data-action="{{ route('getAdminPropertyCategoryByType') }}" onchange="getPropertyCategory(this.value, 'listingType')" id="listingType" class="form-select mb-2" name="listingType" data-control="select2" data-hide-search="true" data-placeholder="Select Listing Type">
                                    <option value="">Select Listing Type</option>
                                    <option value="sale">Sale</option>
                                    <option value="rent">Rent</option>
                                </select>
                                <span id="listingTypeErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6 required">Property Category</label>
                                <select id="propertyCategory" class="form-select mb-2" name="propertyCategory" data-control="select2" data-hide-search="true" data-placeholder="Select Property Category">
                                    <option value="">Select Property Category</option>
                                </select>
                                <span id="propertyCategoryErr" class="text-danger"></span>
                            </div>
                            
                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6 required">Name</label>
                                <input onkeyup="generateSlug(this, '#slug')" type="text" name="name" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Name" value="">
                                <span id="nameErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6 required">Slug</label>
                                <input id="slug" type="text" name="slug" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Slug" value="">
                                <span id="slugErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-4">                        
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option selected value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>

                        </div>                        

                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">
                        <button type="submit" class="btn btn-primary" id="kt_form_submit">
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
        dataUrl = '{{ route("getAdminPropertyType") }}';
        defImage = '{{ asset("public/backend/media/svg/avatars/blank.svg") }}';
    </script>
    <script src="{{ asset('public/backend/js/admin/propertyType.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection