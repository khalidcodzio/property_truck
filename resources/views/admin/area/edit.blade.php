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
                    <h3 class="fw-bold m-0">Edit Area</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminArea') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateArea') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            <div class="col-lg-3">
                                <label class="col-form-label fw-semibold fs-6 required">Country</label>
                                <select data-action="{{ route('fetchStates') }}" onchange="fetchStates(this)" id="country" class="form-select mb-2" name="country" data-control="select2" data-hide-search="false" data-placeholder="Select Country">
                                    <option value="">Select Country</option>
                                    @if(!empty($countryList))
                                    @foreach($countryList as $country)
                                    <option {{ $country->id == $area->countryId? 'selected':'' }} value="{{ $country->id }}">{{ $country->country }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span id="countryErr" class="text-danger"></span>
                            </div>
                            
                            <div class="col-lg-3">
                                <label class="col-form-label fw-semibold fs-6 required">Area</label>
                                <select id="state" class="form-select mb-2" name="state" data-control="select2" data-hide-search="false" data-placeholder="Select Area">
                                    <option value="">Select Area</option>
                                    @if(!empty($stateList))
                                    @foreach($stateList as $state)
                                    <option {{ $state->id == $area->stateId? 'selected':'' }} value="{{ $state->id }}">{{ $state->state }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span id="stateErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-3">
                                <label class="col-form-label fw-semibold fs-6 required">City</label>
                                <select id="city" class="form-select mb-2" name="city" data-control="select2" data-hide-search="false" data-placeholder="Select City">
                                    <option value="">Select City</option>
                                    @if(!empty($cityList))
                                    @foreach($cityList as $city)
                                    <option {{ $city->id == $area->cityId? 'selected':'' }} value="{{ $city->id }}">{{ $city->city }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span id="stateErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-3">                    
                                <label class="col-form-label fw-semibold fs-6 required">Area</label>
                                <input type="text" name="area" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Area" value="{{ $area->name }}">
                                <span id="areaErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-3">                    
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $area->status == 1? 'selected':'' }} value="1">Active</option>
                                    <option {{ $area->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>
                        </div>
                        
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $area->id }}">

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
        dataUrl = '{{ route("getAdminArea") }}';  

        @if($editor)
            //ckeditor_initialize('', false);
            createCkeditor();
        @endif
    </script>
    <script src="{{ asset('public/backend/js/admin/area.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection