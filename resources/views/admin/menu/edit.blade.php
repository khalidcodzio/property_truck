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
                    <h3 class="fw-bold m-0">Edit Menu</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminMenu') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateMenu') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            
                            <div class="col-lg-6">                    
                                <label class="col-form-label fw-semibold fs-6 required">Menu Name</label>
                                <input type="text" name="name" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Menu Name" value="{{ $menuData->name }}">
                                <span id="nameErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-3">
                                <label class="col-form-label fw-semibold fs-6">Assign Menu</label>
                                <select class="form-select mb-2" name="assign" data-allow-clear="true" data-control="select2" data-hide-search="true" data-placeholder="Select Menu" data->
                                    <option value="">Select Menu</option>
                                    <option {{ $menuData->assign == 'header'? 'selected':'' }} value="header">Header</option>
                                    <option {{ $menuData->assign == 'footer-1'? 'selected':'' }} value="footer-1">Footer 1</option>
                                    <option {{ $menuData->assign == 'footer-3'? 'selected':'' }} value="footer-3">Footer 3</option>
                                </select>
                                <span id="assignErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-3">                    
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $menuData->isActive == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $menuData->isActive == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>
                        </div>
                        
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $menuData->id }}">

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
        dataUrl = '{{ route("getAdminMenu") }}';
    </script>
    <script src="{{ asset('public/backend/js/admin/menu.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection