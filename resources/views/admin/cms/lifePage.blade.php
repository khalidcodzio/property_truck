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

	#addMoreEmployeeBtn {
		display: inline-block;
		width: fit-content;
	}

	.section-row {
		border: 1px solid gray;
	    border-radius: 10px;
	    padding: 2rem 1rem;
	    width: 98%;
	    margin: auto;
	}
	
	#stories-div > div{
		position:relative;
	}

	.border {
		padding: 10px;
	}
	
	#stories-div > div{
		position:relative;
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

	#employee-div > div {
	    position: relative;
	}
</style>

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
	<div id="kt_app_content_container" class="app-container  container-fluid ">

		<div class="card mb-5 mb-xl-10">
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_settings_profile_details" aria-expanded="true" aria-controls="kt_site_setting_general_details">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">Banner</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_profile_details" class="collapse">				
				<form id="kt_site_setting_general_details_form" class="form" action="{{ route('adminDoUpdateLifeBanner') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $banner->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $banner->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Title</label>
								<input type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $banner->title ?? null }}">
								<span id="titleErr" class="text-danger"></span>
							</div>
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6">Description</label>
								<textarea rows="6" type="text" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $banner->description ?? null }}</textarea>
								<span id="descriptionErr" class="text-danger"></span>
							</div>

							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6 required">Desktop Banner Image (1920*800)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="desktopBannerImageDisplay" class="image-input-wrapper w-125px h-125px"
										    @if(isset($banner->desktopBannerImage))
										        style="background-image: url('{{ getImg($banner->desktopBannerImage) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#desktopBannerImage'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($banner->desktopBannerImage)? 'display:none':'' }}" id="desktopBannerImageRemoveBtn" onclick="removeMedia({field: '#desktopBannerImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="desktopBannerImage" id="desktopBannerImage" value="{{ $banner->desktopBannerImage ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="desktopBannerImageErr" class="text-danger"></span>
		                        </div>
							</div>
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6 required">Mobile Banner Image (480*462)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="mobileBannerImageDisplay" class="image-input-wrapper w-125px h-125px"
										    @if(isset($banner->mobileBannerImage))
										        style="background-image: url('{{ getImg($banner->mobileBannerImage) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#mobileBannerImage'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($banner->mobileBannerImage)? 'display:none':'' }}" id="mobileBannerImageRemoveBtn" onclick="removeMedia({field: '#mobileBannerImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="mobileBannerImage" id="mobileBannerImage" value="{{ $banner->mobileBannerImage ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="mobileBannerImageErr" class="text-danger"></span>
		                        </div>
							</div>
						</div>
					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_site_setting_general_details_submit">
							<span class="indicator-label">Save Changes</span>
                            <span class="indicator-progress">
                            	Please wait...    
                            	<span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
						</button>
					</div>            
				</form>
			</div>
		</div>

		<div class="card mb-5 mb-xl-10">
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_settings_section5" aria-expanded="true" aria-controls="kt_site_setting_general_details">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">Foundation</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_section5" class="collapse">				
				<form id="kt_about_section5_form" class="form" action="{{ route('adminDoUpdateLifeFoundation') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ isset($foundation->status) && $foundation->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ isset($foundation->status) && $foundation->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $foundation->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
							</div>

							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6">Description</label>
								<textarea data-editor="true" data-height="100" rows="6" type="text" name="foundationDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $foundation->description ?? null }}</textarea>
								<span id="foundationDescriptionErr" class="text-danger"></span>
							</div>

							<div class="row section-row mt-5">

								<!-- 1 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6">Title</label>
									<input type="text" name="insightTitle1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $foundation->insightTitle1 ?? null }}">
									<span id="insightTitle1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6">Description</label>
									<input type="text" name="insightDescription1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $foundation->insightDescription1 ?? null }}">
									<span id="insightDescription1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6">Image (129*124)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="insightImage1Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($foundation->insightImage1))
											        style="background-image: url('{{ getImg($foundation->insightImage1) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#insightImage1'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($foundation->insightImage1)? 'display:none':'' }}" id="insightImage1RemoveBtn" onclick="removeMedia({field: '#insightImage1', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="insightImage1" id="insightImage1" value="{{ $foundation->insightImage1 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="insightImage1Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 2 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6">Title</label>
									<input type="text" name="insightTitle2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $foundation->insightTitle1 ?? null }}">
									<span id="insightTitle2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6">Description</label>
									<input type="text" name="insightDescription2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $foundation->insightDescription2 ?? null }}">
									<span id="insightDescription2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6">Image (129*124)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="insightImage2Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($foundation->insightImage2))
											        style="background-image: url('{{ getImg($foundation->insightImage2) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#insightImage2'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($foundation->insightImage2)? 'display:none':'' }}" id="insightImage2RemoveBtn" onclick="removeMedia({field: '#insightImage2', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="insightImage2" id="insightImage2" value="{{ $foundation->insightImage2 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="insightImage2Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 3 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6">Title</label>
									<input type="text" name="insightTitle3" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $foundation->insightTitle3 ?? null }}">
									<span id="insightTitle3Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6">Description</label>
									<input type="text" name="insightDescription3" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $foundation->insightDescription3 ?? null }}">
									<span id="insightDescription3Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6">Image (129*124)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="insightImage3Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($foundation->insightImage3))
											        style="background-image: url('{{ getImg($foundation->insightImage3) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#insightImage3'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($foundation->insightImage3)? 'display:none':'' }}" id="insightImage3RemoveBtn" onclick="removeMedia({field: '#insightImage3', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="insightImage3" id="insightImage3" value="{{ $foundation->insightImage3 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="insightImage3Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 4 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6">Title</label>
									<input type="text" name="insightTitle4" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $foundation->insightTitle4 ?? null }}">
									<span id="insightTitle4Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6">Description</label>
									<input type="text" name="insightDescription4" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $foundation->insightDescription4 ?? null }}">
									<span id="insightDescription4Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6">Image (129*124)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="insightImage4Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($foundation->insightImage4))
											        style="background-image: url('{{ getImg($foundation->insightImage4) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#insightImage4'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($foundation->insightImage4)? 'display:none':'' }}" id="insightImage4RemoveBtn" onclick="removeMedia({field: '#insightImage4', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="insightImage4" id="insightImage4" value="{{ $foundation->insightImage4 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="insightImage4Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 5 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6">Title</label>
									<input type="text" name="insightTitle5" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $foundation->insightTitle5 ?? null }}">
									<span id="insightTitle5Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6">Description</label>
									<input type="text" name="insightDescription5" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $foundation->insightDescription5 ?? null }}">
									<span id="insightDescription5Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6">Image (129*124)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="insightImage5Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($foundation->insightImage5))
											        style="background-image: url('{{ getImg($foundation->insightImage5) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#insightImage5'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($foundation->insightImage5)? 'display:none':'' }}" id="insightImage5RemoveBtn" onclick="removeMedia({field: '#insightImage5', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="insightImage5" id="insightImage5" value="{{ $foundation->insightImage5 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="insightImage5Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 6 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6">Title</label>
									<input type="text" name="insightTitle6" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $foundation->insightTitle6 ?? null }}">
									<span id="insightTitle6Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6">Description</label>
									<input type="text" name="insightDescription6" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $foundation->insightDescription6 ?? null }}">
									<span id="insightDescription6Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6">Image (129*124)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="insightImage6Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($foundation->insightImage6))
											        style="background-image: url('{{ getImg($foundation->insightImage6) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#insightImage6'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($foundation->insightImage6)? 'display:none':'' }}" id="insightImage6RemoveBtn" onclick="removeMedia({field: '#insightImage6', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="insightImage6" id="insightImage6" value="{{ $foundation->insightImage6 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="insightImage6Err" class="text-danger"></span>
			                        </div>
								</div>

							</div>
							
						</div>
					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_about_section5_form_submit">
							<span class="indicator-label">Save Changes</span>
                            <span class="indicator-progress">
                            	Please wait...    
                            	<span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
						</button>
					</div>            
				</form>
			</div>
		</div>

		<div class="card mb-5 mb-xl-10">
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_settings_section6" aria-expanded="true" aria-controls="kt_site_setting_general_details">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">People@BirlaNu</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_section6" class="collapse">				
				<form id="kt_about_section6_form" class="form" action="{{ route('adminDoUpdateLifePeople') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ isset($people->status) && $people->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ isset($people->status) && $people->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $people->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
							</div>

							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6 required">Title</label>
								<input type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $people->title ?? null }}">
								<span id="titleErr" class="text-danger"></span>
							</div>

							<h2 class="mt-5 text-center">Culture</h2>

							<div class="row section-row mt-5">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="cultureHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $people->culture->heading ?? null }}">
									<span id="cultureHeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="cultureTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $people->culture->title ?? null }}">
									<span id="cultureTitleErr" class="text-danger"></span>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6">Description</label>
									<textarea data-editor="true" data-height="100" name="cultureDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $people->culture->description ?? null }}">{{ $people->culture->description ?? null }}</textarea>
									<span id="cultureDescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Select Values</label>
                                    <select id="cultureValues" class="form-select mb-2" name="cultureValues[]" data-control="select2" data-hide-search="false" data-placeholder="Select Values" multiple data-allow-clear="true">
                                        <option value="">Select Values</option>
                                        @if(!empty($ourValues))
                                        @foreach($ourValues as $value)
                                        <option {{ (!empty($people->culture->values) && in_array($value->id, $people->culture->values))? 'selected':'' }} value="{{ $value->id }}">{{ $value->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="cultureValuesErr" class="text-danger"></span>
                                </div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (519*724)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="cultureImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($people->culture->image))
											        style="background-image: url('{{ getImg($people->culture->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#cultureImage'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($people->culture->image)? 'display:none':'' }}" id="cultureImageRemoveBtn" onclick="removeMedia({field: '#cultureImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="cultureImage" id="cultureImage" value="{{ $people->culture->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="cultureImageErr" class="text-danger"></span>
			                        </div>
								</div>

							</div>

							<h2 class="mt-5 text-center">Benefits</h2>

							<div class="row section-row mt-5">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="benefitsHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $people->benefits->heading ?? null }}">
									<span id="benefitsHeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="benefitsTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $people->benefits->title ?? null }}">
									<span id="benefitsTitleErr" class="text-danger"></span>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6">Description</label>
									<textarea data-editor="true" data-height="100" name="benefitsDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $people->benefits->description ?? null }}">{{ $people->benefits->description ?? null }}</textarea>
									<span id="benefitsDescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Select Values</label>
                                    <select id="benefitsValues" class="form-select mb-2" name="benefitsValues[]" data-control="select2" data-hide-search="false" data-placeholder="Select Values" multiple data-allow-clear="true">
                                        <option value="">Select Values</option>
                                        @if(!empty($ourValues))
                                        @foreach($ourValues as $value)
                                        <option {{ (!empty($people->benefits->values) && in_array($value->id, $people->benefits->values))? 'selected':'' }} value="{{ $value->id }}">{{ $value->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="benefitsValuesErr" class="text-danger"></span>
                                </div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (519*724)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="benefitsImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($people->benefits->image))
											        style="background-image: url('{{ getImg($people->benefits->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#benefitsImage'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($people->benefits->image)? 'display:none':'' }}" id="benefitsImageRemoveBtn" onclick="removeMedia({field: '#benefitsImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="benefitsImage" id="benefitsImage" value="{{ $people->benefits->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="benefitsImageErr" class="text-danger"></span>
			                        </div>
								</div>

							</div>

							<h2 class="mt-5 text-center">Leadership & Development</h2>

							<div class="row section-row mt-5">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="leadershipHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $people->leadership->heading ?? null }}">
									<span id="leadershipHeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="leadershipTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $people->leadership->title ?? null }}">
									<span id="leadershipTitleErr" class="text-danger"></span>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6">Description</label>
									<textarea data-editor="true" data-height="100" name="leadershipDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $people->leadership->description ?? null }}">{{ $people->leadership->description ?? null }}</textarea>
									<span id="leadershipDescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Select Values</label>
                                    <select id="leadershipValues" class="form-select mb-2" name="leadershipValues[]" data-control="select2" data-hide-search="false" data-placeholder="Select Values" multiple data-allow-clear="true">
                                        <option value="">Select Values</option>
                                        @if(!empty($ourValues))
                                        @foreach($ourValues as $value)
                                        <option {{ (!empty($people->leadership->values) && in_array($value->id, $people->leadership->values))? 'selected':'' }} value="{{ $value->id }}">{{ $value->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="leadershipValuesErr" class="text-danger"></span>
                                </div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (519*724)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="leadershipImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($people->leadership->image))
											        style="background-image: url('{{ getImg($people->leadership->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#leadershipImage'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($people->leadership->image)? 'display:none':'' }}" id="leadershipImageRemoveBtn" onclick="removeMedia({field: '#leadershipImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="leadershipImage" id="leadershipImage" value="{{ $people->leadership->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="leadershipImageErr" class="text-danger"></span>
			                        </div>
								</div>

							</div>

							<h2 class="mt-5 text-center">Diversity & Inclusion</h2>

							<div class="row section-row mt-5">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="diversityHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $people->diversity->heading ?? null }}">
									<span id="diversityHeadingErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="diversityTitle" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $people->diversity->title ?? null }}">
									<span id="diversityTitleErr" class="text-danger"></span>
								</div>

								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6">Description</label>
									<textarea data-editor="true" data-height="100" name="diversityDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $people->diversity->description ?? null }}">{{ $people->diversity->description ?? null }}</textarea>
									<span id="diversityDescriptionErr" class="text-danger"></span>
								</div>

								<div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Select Values</label>
                                    <select id="diversityValues" class="form-select mb-2" name="diversityValues[]" data-control="select2" data-hide-search="false" data-placeholder="Select Values" multiple data-allow-clear="true">
                                        <option value="">Select Values</option>
                                        @if(!empty($ourValues))
                                        @foreach($ourValues as $value)
                                        <option {{ (!empty($people->diversity->values) && in_array($value->id, $people->diversity->values))? 'selected':'' }} value="{{ $value->id }}">{{ $value->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="diversityValuesErr" class="text-danger"></span>
                                </div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (519*724)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="diversityImageDisplay" class="image-input-wrapper w-125px h-125px"
											    @if(isset($people->diversity->image))
											        style="background-image: url('{{ getImg($people->diversity->image) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#diversityImage'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($people->diversity->image)? 'display:none':'' }}" id="diversityImageRemoveBtn" onclick="removeMedia({field: '#diversityImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="diversityImage" id="diversityImage" value="{{ $people->diversity->image ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="diversityImageErr" class="text-danger"></span>
			                        </div>
								</div>

							</div>
							
						</div>
					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_about_section6_form_submit">
							<span class="indicator-label">Save Changes</span>
                            <span class="indicator-progress">
                            	Please wait...    
                            	<span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
						</button>
					</div>            
				</form>
			</div>
		</div>

		<div class="card mb-5 mb-xl-10">
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_settings_section7" aria-expanded="true" aria-controls="kt_site_setting_general_details">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">Employee Speak</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_section7" class="collapse">				
				<form id="kt_about_section7_form" class="form" action="{{ route('adminDoUpdateLifeEmployee') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ isset($employees->status) && $employees->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ isset($employees->status) && $employees->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $employees->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
							</div>

							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6">Button Name</label>
								<input type="text" name="buttonName" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Button Name" value="{{ $employees->buttonName ?? null }}">
								<span id="buttonNameErr" class="text-danger"></span>
							</div>

							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6">Button Link</label>
								<input type="text" name="buttonLink" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Button Link" value="{{ $employees->buttonLink ?? null }}">
								<span id="buttonLinkErr" class="text-danger"></span>
							</div>

							<h2 class="mt-5 text-center">Employees</h2>

							<div class="row section-row">

								<div class="col-lg-12">                        
                                    <label class="col-form-label fw-semibold fs-6">Select Testimonials</label>
                                    <select data-url="{{ route('getAdminSolutionTestimonial') }}" id="testimonials" class="mb-2" name="testimonials[]" data-hide-search="true" data-placeholder="Select Testimonials" data-allow-clear="true" multiple>
                                        @if(!empty($testimonialList))
                                        @foreach($testimonialList as $testim)
                                        <option selected value="{{ $testim->id }}">{{ $testim->name }} ({{ ucwords($testim->type) }})</option>
                                        @endforeach
                                        @endif
                                    </select>
                                    <span id="testimonialsErr" class="text-danger"></span>
                                </div>


								<div id="employee-div" class="mt-5" style="display:none;">
									@if(!empty($employees->employees))
									@php $cs=0; @endphp
									@foreach($employees->employees as $employee)
									<div id="employee-{{ $cs }}" class="row mb-6 border">   

										<a onclick="removeEmployee('{{ $cs }}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-recent-awards"></span></a>

										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6 required">Name</label>
											<input type="text" name="employeeTitle[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Name" value="{{ $employee->title ?? null }}">
											<span id="employeeTitle_{{ $cs }}Err" class="text-danger"></span>
										</div>
										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6 required">Video</label>
											<textarea rows="6" type="text" name="employeeVideo[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Video">{{ $employee->video }}</textarea>
											<span id="employeeVideo_{{ $cs }}Err" class="text-danger"></span>
										</div>
									</div>
									@php $cs++; @endphp
									@endforeach
									@else
									<div id="employee-0" class="row mb-6 border">                    
										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6 required">Title</label>
											<input type="text" name="employeeTitle[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="">
											<span id="employeeTitle_0Err" class="text-danger"></span>
										</div>
										<div class="col-lg-6">                        
											<label class="col-form-label fw-semibold fs-6 required">Video</label>
											<textarea rows="6" type="text" name="employeeVideo[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Video"></textarea>
											<span id="employeeVideo_0Err" class="text-danger"></span>
										</div>
									</div>
									@endif
								</div>
								
								<button style="display:none;" id="addMoreEmployeeBtn" onclick="addMoreEmployee(this)" type="button" class="btn btn-primary btn-sm">Add More</button>

							</div>							
							
						</div>
					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_about_section7_form_submit">
							<span class="indicator-label">Save Changes</span>
                            <span class="indicator-progress">
                            	Please wait...    
                            	<span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
						</button>
					</div>            
				</form>
			</div>
		</div>

		<div class="card mb-5 mb-xl-10"   >
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_metaData">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">Meta Data</h3>
				</div>
			</div>

			<div id="kt_metaData" class="collapse">				
				<form id="kt_metaData_form" class="form" action="{{ route('adminDoUpdateMetaData') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">   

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

							<input type="hidden" name="module" value="lifePage">
							<input type="hidden" name="contentId" value="">

						</div>
					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_metaData_submit">
							<span class="indicator-label">Save Changes</span>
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
	<script type="text/javascript">

		@if($editor)
            //ckeditor_initialize('', false);
            createCkeditor();
        @endif

		//Journey
		const addMoreEmployee = (event) => {
			let totalEmployee = $("#employee-div").children().length;
			let newEmployee = (totalEmployee+1)-1;

			$("#employee-div").append(`
				<div id="employee-${newEmployee}" class="row mb-6 border">   
					
					<a onclick="removeEmployee('${newEmployee}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-recent-awards"></span></a>

					<div class="col-lg-6">                        
						<label class="col-form-label fw-semibold fs-6 required">Title</label>
						<input type="text" name="employeeTitle[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="">
						<span id="employeeTitle_${newEmployee}Err" class="text-danger"></span>
					</div>

					<div class="col-lg-6">                        
						<label class="col-form-label fw-semibold fs-6 required">Description</label>
						<textarea rows="6" type="text" name="employeeVideo[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Video"></textarea>
						<span id="employeeVideo_${newEmployee}Err" class="text-danger"></span>
					</div>
				</div>
			`);

		}

		const removeEmployee = (id) => {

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
		           let totalEmployee = $("#employee-div").children().length;
					if (totalEmployee > 1) {
						$("#employee-"+id).remove();
					} else {
						toastr.error("Sorry, deleting all is not possible.");
					}		             
		        }
		    }));
		}
	</script>

	<script type="text/javascript">
        function initializeTomSelect(selector, isAjax = false) {
            let $select = $(selector);
            let selectId = $select.attr("id"); // Get the ID
            let url = $select.data("url") || null; // Get data-url if present (for AJAX)

            let selectInstance = new TomSelect(selector, {
                valueField: 'id',
                labelField: 'text',
                searchField: 'text',
                persist: false,
                create: false,
                preload: false,
                plugins: {
                    drag_drop: {}, // Enables drag-and-drop sorting
                    remove_button: { title: 'Remove this item' } // Adds remove button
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
                        return `<div>${escape(item.text)}</div>`;
                    },
                    item: function (item, escape) {
                        return `<div class="sortable-item">${escape(item.text)}</div>`;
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

        initializeTomSelect("#testimonials", true);
    </script>

	<!--begin::Custom Javascript(used for this page only)-->
	<script src="{{ asset('public/backend') }}/js/admin/lifePage.js?v={{ env('ASSET_VERSION') }}"></script>
	<!--end::Custom Javascript-->

@endsection