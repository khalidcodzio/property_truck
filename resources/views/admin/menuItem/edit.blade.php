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
                    <h3 class="fw-bold m-0">Edit Menu Item</h3>
                </div>

                <div class="card-title">
                    <a href="{{ route('adminMenuItem') }}" class="btn btn-primary">Back</a>
                </div>

            </div>
            
            <div id="kt_account_settings_profile_details" class="collapse show">                
                <form id="kt_form_update" class="form" action="{{ route('adminDoUpdateMenuItem') }}">
                    <div class="card-body border-top p-9">

                        <div class="row mb-6">
                            
                            <div class="col-lg-6">                    
                                <label class="col-form-label fw-semibold fs-6 required">Menu Item Name</label>
                                <input type="text" name="name" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Menu Item Name" value="{{ $menuItem->name ?? null }}">
                                <span id="nameErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">                    
                                <label class="col-form-label fw-semibold fs-6">Menu Link</label>
                                <input type="text" name="link" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Menu Link" value="{{ $menuItem->link ?? null }}">
                                <span id="linkErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-12">                    
                                <label class="col-form-label fw-semibold fs-6">Description</label>
                                <textarea data-editor="true" data-height="200" id="description" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $menuItem->description ?? null }}</textarea>
                                <span id="descriptionErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-4">
                                <label class="col-form-label fw-semibold fs-6">Clickable</label>
                                <select class="form-select mb-2" name="clickable" data-control="select2" data-hide-search="true" data-placeholder="Select Clickable" data->
                                    <option value="">Select Menu</option>
                                    <option {{ $menuItem->clickable? 'selected':'' }} value="1">Yes</option>
                                    <option {{ !$menuItem->clickable? 'selected':'' }} value="0">No</option>
                                </select>
                                <span id="clickableErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-4">
                                <label class="col-form-label fw-semibold fs-6">Mega Menu</label>
                                <select class="form-select mb-2" name="megaMenu" data-control="select2" data-hide-search="true" data-placeholder="Select Mega Menu">
                                    <option value="">Select Menu</option>
                                    <option {{ $menuItem->megamenu? 'selected':'' }} value="1">Yes</option>
                                    <option {{ !$menuItem->megamenu? 'selected':'' }} value="0">No</option>
                                </select>
                                <span id="megaMenuErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-4">                    
                                <label class="col-form-label fw-semibold fs-6 required">Status</label>
                                <select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $menuItem->isActive? 'selected':'' }} value="1">Active</option>
                                    <option {{ !$menuItem->isActive? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6">Select Submenu 1</label>
                                <select id="submenu1" class="form-select mb-2" name="submenu1[]" data-control="select2" data-hide-search="false" data-placeholder="Select Submenu" multiple data-allow-clear="true">
                                    <option value="">Select Submenu</option>
                                    @if(!empty($menuItemList))
                                    @foreach($menuItemList as $menuItemL)
                                    @php $submenu1 = !empty($menuItem->submenu1)? json_decode($menuItem->submenu1):[];  @endphp
                                    <option {{ in_array($menuItemL->id, $submenu1)? 'selected':'' }} value="{{ $menuItemL->id }}">{{ $menuItemL->name }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span id="submenu1Err" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6">Select Submenu 2</label>
                                <select id="submenu2" class="form-select mb-2" name="submenu2[]" data-control="select2" data-hide-search="false" data-placeholder="Select Submenu" multiple data-allow-clear="true">
                                    <option value="">Select Submenu</option>
                                    @if(!empty($menuItemList))
                                    @foreach($menuItemList as $menuItemL)
                                    @php $submenu2 = !empty($menuItem->submenu2)? json_decode($menuItem->submenu2):[];  @endphp
                                    <option {{ in_array($menuItemL->id, $submenu2)? 'selected':'' }} value="{{ $menuItemL->id }}">{{ $menuItemL->name }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span id="submenu2Err" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6">Select Submenu 3</label>
                                <select id="submenu3" class="form-select mb-2" name="submenu3[]" data-control="select2" data-hide-search="false" data-placeholder="Select Submenu" multiple data-allow-clear="true">
                                    <option value="">Select Submenu</option>
                                    @if(!empty($menuItemList))
                                    @foreach($menuItemList as $menuItemL)
                                    @php $submenu3 = !empty($menuItem->submenu3)? json_decode($menuItem->submenu3):[];  @endphp
                                    <option {{ in_array($menuItemL->id, $submenu3)? 'selected':'' }} value="{{ $menuItemL->id }}">{{ $menuItemL->name }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span id="submenu3Err" class="text-danger"></span>
                            </div>

                            <div class="col-lg-6">                        
                                <label class="col-form-label fw-semibold fs-6">Select Submenu 4</label>
                                <select id="submenu4" class="form-select mb-2" name="submenu4[]" data-control="select2" data-hide-search="false" data-placeholder="Select Submenu" multiple data-allow-clear="true">
                                    <option value="">Select Submenu</option>
                                    @if(!empty($menuItemList))
                                    @foreach($menuItemList as $menuItemL)
                                    @php $submenu4 = !empty($menuItem->submenu4)? json_decode($menuItem->submenu4):[];  @endphp
                                    <option {{ in_array($menuItemL->id, $submenu4)? 'selected':'' }} value="{{ $menuItemL->id }}">{{ $menuItemL->name }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <span id="submenu4Err" class="text-danger"></span>
                            </div>

                            <div class="col-lg-2">                        
                                <label class="col-form-label fw-semibold fs-6">Image (299*417)</label>
                                <div>
                                    <div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
                                        <div id="menuItemImageDisplay" class="image-input-wrapper w-125px h-125px"
                                            @if(isset($menuItem->thumbnail))
                                                style="background-image: url('{{ getImg($menuItem->thumbnail) }}')"
                                            @else
                                                style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
                                            @endif>
                                        </div>
                                        
                                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#menuItemImage'})">
                                            <i class="ki-outline ki-pencil fs-7"></i>
                                        </label>

                                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <span style="{{ !isset($menuItem->thumbnail)? 'display:none':'' }}" id="menuItemImageRemoveBtn" onclick="removeMedia({field: '#menuItemImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
                                            <i class="ki-outline ki-cross fs-2"></i>                            
                                        </span>

                                        <input type="hidden" name="menuItemImage" id="menuItemImage" value="{{ $menuItem->thumbnail ?? null }}">
                                    </div>
                                    <div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
                                    <span id="menuItemImageErr" class="text-danger"></span>
                                </div>
                            </div>

                        </div>
                        
                    </div>

                    <div class="d-flex justify-content-end py-6 px-9">

                        <input type="hidden" name="id" value="{{ $menuItem->id }}">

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
        dataUrl = '{{ route("getAdminMenuItem") }}';

        @if($editor)
            //ckeditor_initialize('', false);
            createCkeditor();
        @endif
    </script>
    <script src="{{ asset('public/backend/js/admin/menuItem.js') }}?v={{ env('ASSET_VERSION') }}"></script>

@endsection