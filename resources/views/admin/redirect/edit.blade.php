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
                    <h3 class="fw-bold m-0">Edit Redirect</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminRedirect') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateRedirect') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            
                            <div class="col-lg-12">                        
                                <label class="col-form-label fw-semibold fs-6 required">Old Url</label>
                                <input type="text" name="oldUrl" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Old Url" value="{{ $redirect->oldUrl ?? null }}">
                                <span id="oldUrlErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-12">                        
                                <label class="col-form-label fw-semibold fs-6 required">New Url</label>
                                <input type="text" name="newUrl" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="New Url" value="{{ $redirect->newUrl ?? null }}">
                                <span id="newUrlErr" class="text-danger"></span>
                            </div>
                        </div>
                        
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $redirect->id }}">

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
        dataUrl = '{{ route("getAdminRedirect") }}';
    </script>
    <script src="{{ asset('public/backend/js/admin/redirect.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection