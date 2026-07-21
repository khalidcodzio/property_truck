@extends('admin.vwAdminMaster')

@section('content')

<style type="text/css">
	.border {
		padding: 10px;
	}
	
	#stories-div > div{
		position:relative;
	}

	.remove-customer-stories{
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
</style>

<!--begin::Content-->
<div id="kt_app_content" class="app-content  flex-column-fluid " >
	<div id="kt_app_content_container" class="app-container  container-fluid ">

		<div class="card mb-5 mb-xl-10">
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_settings_profile_details" aria-expanded="true" aria-controls="kt_site_setting_general_details">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">Features</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_profile_details" class="collapse">				
				<form id="kt_site_setting_general_details_form" class="form" action="{{ route('adminDoUpdateHomeFeatures') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $features->status == '1'? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $features->status == '0'? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
						</div>

						<div class="row mb-6 border">           
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6 required">Title</label>
								<textarea data-editor="true" data-height="100" type="text" name="title1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title">{{ $features->title1 ?? null }}</textarea>
								<span id="title1Err" class="text-danger"></span>
							</div>
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6">Description</label>
								<textarea data-editor="true" data-height="100" rows="6" type="text" name="description1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $features->description1 ?? null }}</textarea>
								<span id="description1Err" class="text-danger"></span>
							</div>
							<div class="col-lg-3">                        
								<label class="col-form-label fw-semibold fs-6 required">Image (115*86)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="featureImg1Display" class="image-input-wrapper w-125px h-125px"
										    @if(isset($features->featureImg1))
										        style="background-image: url('{{ getImg($features->featureImg1) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#featureImg1'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($features->featureImg1)? 'display:none':'' }}" id="featureImg1RemoveBtn" onclick="removeMedia({field: '#featureImg1', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="featureImg1" id="featureImg1" value="{{ $features->featureImg1 ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="featureImg1Err" class="text-danger"></span>
		                        </div>
							</div>
						</div>
						<div class="row mb-6 border">                    
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6 required">Title</label>
								<textarea data-editor="true" data-height="100" type="text" name="title2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title">{{ $features->title2 ?? null }}</textarea>
								<span id="title2Err" class="text-danger"></span>
							</div>
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6">Description</label>
								<textarea data-editor="true" data-height="100" rows="6" type="text" name="description2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $features->description2 ?? null }}</textarea>
								<span id="description2Err" class="text-danger"></span>
							</div>
							<div class="col-lg-3">                        
								<label class="col-form-label fw-semibold fs-6 required">Image (115*86)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="featureImg2Display" class="image-input-wrapper w-125px h-125px"
										    @if(isset($features->featureImg2))
										        style="background-image: url('{{ getImg($features->featureImg2) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#featureImg2'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($features->featureImg2)? 'display:none':'' }}" id="featureImg2RemoveBtn" onclick="removeMedia({field: '#featureImg2', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="featureImg2" id="featureImg2" value="{{ $features->featureImg2 ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="featureImg2Err" class="text-danger"></span>
		                        </div>
							</div>
						</div>
						<div class="row mb-6 border">                    
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6 required">Title</label>
								<textarea data-editor="true" data-height="100" type="text" name="title3" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title">{{ $features->title3 ?? null }}</textarea>
								<span id="title3Err" class="text-danger"></span>
							</div>
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6">Description</label>
								<textarea data-editor="true" data-height="100" rows="6" type="text" name="description3" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $features->description3 ?? null }}</textarea>
								<span id="description3Err" class="text-danger"></span>
							</div>
							<div class="col-lg-3">                        
								<label class="col-form-label fw-semibold fs-6 required">Image (115*86)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="featureImg3Display" class="image-input-wrapper w-125px h-125px"
										    @if(isset($features->featureImg3))
										        style="background-image: url('{{ getImg($features->featureImg3) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#featureImg3'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($features->featureImg3)? 'display:none':'' }}" id="featureImg3RemoveBtn" onclick="removeMedia({field: '#featureImg3', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="featureImg3" id="featureImg3" value="{{ $features->featureImg3 ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="featureImg3Err" class="text-danger"></span>
		                        </div>
							</div>
						</div>
						<div class="row mb-6 border">                    
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6 required">Title</label>
								<textarea data-editor="true" data-height="100" type="text" name="title4" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title">{{ $features->title4 ?? null }}</textarea>
								<span id="title4Err" class="text-danger"></span>
							</div>
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6">Description</label>
								<textarea data-editor="true" data-height="100" rows="6" type="text" name="description4" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $features->description4 ?? null }}</textarea>
								<span id="description4Err" class="text-danger"></span>
							</div>
							<div class="col-lg-3">                        
								<label class="col-form-label fw-semibold fs-6 required">Image (115*86)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="featureImg4Display" class="image-input-wrapper w-125px h-125px"
										    @if(isset($features->featureImg4))
										        style="background-image: url('{{ getImg($features->featureImg4) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#featureImg4'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($features->featureImg4)? 'display:none':'' }}" id="featureImg4RemoveBtn" onclick="removeMedia({field: '#featureImg4', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="featureImg4" id="featureImg4" value="{{ $features->featureImg4 ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="featureImg4Err" class="text-danger"></span>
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

		<div class="card mb-5 mb-xl-10"   >
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_customer_annoucement_bar">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">Announcement Banner</h3>
				</div>
			</div>

			<div id="kt_customer_annoucement_bar" class="collapse">				
				<form id="kt_customer_annoucement_bar_form" class="form" action="{{ route('adminDoUpdateHomeAnnouncement') }}">
					<div class="card-body border-top p-9">
						<div class="row mb-6">                    
							<div class="col-lg-3">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $announcementBanner && $announcementBanner->status == '1'? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $announcementBanner && $announcementBanner->status == '0'? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6 required">Desktop Banner (1920*430)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="desktopBannerDisplay" class="image-input-wrapper w-125px h-125px"
										    @if(isset($announcementBanner->desktopBanner))
										        style="background-image: url('{{ getImg($announcementBanner->desktopBanner) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#desktopBanner'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($announcementBanner->desktopBanner)? 'display:none':'' }}" id="desktopBannerRemoveBtn" onclick="removeMedia({field: '#desktopBanner', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="desktopBanner" id="desktopBanner" value="{{ $announcementBanner->desktopBanner ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="desktopBannerErr" class="text-danger"></span>
		                        </div>
							</div>
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6 required">Mobile Banner (375*275)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="mobileBannerDisplay" class="image-input-wrapper w-125px h-125px"
										    @if(isset($announcementBanner->mobileBanner))
										        style="background-image: url('{{ getImg($announcementBanner->mobileBanner) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#mobileBanner'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($announcementBanner->mobileBanner)? 'display:none':'' }}" id="mobileBannerRemoveBtn" onclick="removeMedia({field: '#mobileBanner', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="mobileBanner" id="mobileBanner" value="{{ $announcementBanner->mobileBanner ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="mobileBannerErr" class="text-danger"></span>
		                        </div>
							</div>
						</div>
					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_customer_annoucement_bar_submit">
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
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_customer_stories">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">About</h3>
				</div>
			</div>

			<div id="kt_customer_stories" class="collapse">				
				<form id="kt_customer_stories_form" class="form" action="{{ route('adminDoUpdateHomeAbout') }}">
					<div class="card-body border-top p-9">
						<div class="row mb-6">                    
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $about->status == '1'? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $about->status == '0'? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $about->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
							</div>
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6 required">Description</label>
								<textarea data-editor="true" data-height="200" type="text" name="sectionDescription" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $about->sectionDescription ?? null }}</textarea>
								<span id="sectionDescriptionErr" class="text-danger"></span>
							</div>
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6 required">Image (230*193)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="awardImage1Display" class="image-input-wrapper w-125px h-125px"
										    @if(isset($about->awardImage1))
										        style="background-image: url('{{ getImg($about->awardImage1) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#awardImage1'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($about->awardImage1)? 'display:none':'' }}" id="awardImage1RemoveBtn" onclick="removeMedia({field: '#awardImage1', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="awardImage1" id="awardImage1" value="{{ $about->awardImage1 ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="awardImage1Err" class="text-danger"></span>
		                        </div>
							</div>
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6 required">Image (230*193)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="awardImage2Display" class="image-input-wrapper w-125px h-125px"
										    @if(isset($about->awardImage2))
										        style="background-image: url('{{ getImg($about->awardImage2) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#awardImage2'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($about->awardImage2)? 'display:none':'' }}" id="awardImage2RemoveBtn" onclick="removeMedia({field: '#awardImage2', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="awardImage2" id="awardImage2" value="{{ $about->awardImage2 ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="awardImage2Err" class="text-danger"></span>
		                        </div>
							</div>
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6 required">Image (230*193)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="awardImage3Display" class="image-input-wrapper w-125px h-125px"
										    @if(isset($about->awardImage3))
										        style="background-image: url('{{ getImg($about->awardImage3) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#awardImage3'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($about->awardImage3)? 'display:none':'' }}" id="awardImage3RemoveBtn" onclick="removeMedia({field: '#awardImage3', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="awardImage3" id="awardImage3" value="{{ $about->awardImage3 ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="awardImage3Err" class="text-danger"></span>
		                        </div>
							</div>
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6">Image (230*193)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="awardImage4Display" class="image-input-wrapper w-125px h-125px"
										    @if(isset($about->awardImage4))
										        style="background-image: url('{{ getImg($about->awardImage4) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#awardImage4'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($about->awardImage4)? 'display:none':'' }}" id="awardImage4RemoveBtn" onclick="removeMedia({field: '#awardImage4', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="awardImage4" id="awardImage4" value="{{ $about->awardImage4 ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="awardImage4Err" class="text-danger"></span>
		                        </div>
							</div>
							<div class="col-lg-2">                        
								<label class="col-form-label fw-semibold fs-6">Image (230*193)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="awardImage5Display" class="image-input-wrapper w-125px h-125px"
										    @if(isset($about->awardImage5))
										        style="background-image: url('{{ getImg($about->awardImage5) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#awardImage5'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($about->awardImage5)? 'display:none':'' }}" id="awardImage5RemoveBtn" onclick="removeMedia({field: '#awardImage5', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="awardImage5" id="awardImage5" value="{{ $about->awardImage5 ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="awardImage5Err" class="text-danger"></span>
		                        </div>
							</div>
						</div>

						<div id="stories-div">
							@if(!empty($about->sections))
							@php $cs=0; @endphp
							@foreach($about->sections as $section)
							<div id="story-{{ $cs }}" class="row mb-6 border">   

								<a onclick="removeCustomerStories('{{ $cs }}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-customer-stories"></span></a>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Name</label>
									<input type="text" name="name[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Name" value="{{ $section->name ?? null }}">
									<span id="name_0Err" class="text-danger"></span>
								</div>
								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (519*394)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="sectionImage{{ $cs }}Display" class="image-input-wrapper w-125px h-125px"
												@if(isset($section->sectionImage))
											        style="background-image: url('{{ getImg($section->sectionImage) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Section Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#sectionImage{{ $cs }}'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Section Image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($section->sectionImage)? 'display:none':'' }}" id="sectionImage{{ $cs }}RemoveBtn" onclick="removeMedia({field: '#sectionImage{{ $cs }}', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Section Image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="sectionImage[]" id="sectionImage{{ $cs }}" value="{{ $section->sectionImage ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="sectionImage_{{ $cs }}Err" class="text-danger"></span>
			                        </div>
								</div>
								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea data-editor="true" data-height="200" rows="6" type="text" name="description[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $section->description }}</textarea>
									<span id="description_0Err" class="text-danger"></span>
								</div>
							</div>
							@php $cs++; @endphp
							@endforeach
							@else
							<div id="story-0" class="row mb-6 border">                    
								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Name</label>
									<input type="text" name="name[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Name" value="">
									<span id="name_0Err" class="text-danger"></span>
								</div>
								<div class="col-lg-3">                        
									<label class="col-form-label fw-semibold fs-6 required">Section Image (519*394)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="sectionImage0Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')">
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Section Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#sectionImage0'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Section Image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="display:none" id="sectionImage0RemoveBtn" onclick="removeMedia({field: '#sectionImage0', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Section Image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="sectionImage[]" id="sectionImage0" value="">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="sectionImage_0Err" class="text-danger"></span>
			                        </div>
								</div>
								<div class="col-lg-12">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<textarea data-editor="true" data-height="200" rows="6" type="text" name="description[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description"></textarea>
									<span id="description_0Err" class="text-danger"></span>
								</div>
							</div>
							@endif
						</div>

						<button onclick="addMoreStories(this)" type="button" class="btn btn-primary btn-sm">Add More</button>

					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_customer_stories_submit">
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
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_scripts">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">CSR</h3>
				</div>
			</div>

			<div id="kt_scripts" class="collapse">				
				<form id="kt_site_setting_scripts_form" class="form" action="{{ route('adminDoUpdateHomeCsr') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">                    
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6 required">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $csr->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
							</div>
							<!-- <div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Title</label>
								<input type="text" name="title" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $csr->title ?? null }}">
								<span id="titleErr" class="text-danger"></span>
							</div> -->
							<div class="col-lg-12">                        
								<label class="col-form-label fw-semibold fs-6 required">Description</label>
								<textarea data-editor="true" data-height="200" name="description" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description">{{ $csr->description ?? null }}</textarea>
								<span id="descriptionErr" class="text-danger"></span>
							</div>
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ $csr->status == '1'? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ $csr->status == '0'? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-3">                        
								<label class="col-form-label fw-semibold fs-6 required">Background Image (1600*715)</label>
								<div>
		                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
										<div id="backgroundImageDisplay" class="image-input-wrapper w-125px h-125px"
										    @if(isset($csr->backgroundImage))
										        style="background-image: url('{{ getImg($csr->backgroundImage) }}')"
										    @else
										    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
										    @endif>
										</div>
										
										<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change background image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#backgroundImage'})">
											<i class="ki-outline ki-pencil fs-7"></i>
										</label>

										<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel background image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<span style="{{ !isset($csr->backgroundImage)? 'display:none':'' }}" id="backgroundImageRemoveBtn" onclick="removeMedia({field: '#backgroundImage', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove background image">
											<i class="ki-outline ki-cross fs-2"></i>                            
										</span>

										<input type="hidden" name="backgroundImage" id="backgroundImage" value="{{ $csr->backgroundImage ?? null }}">
									</div>
									<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
									<span id="backgroundImageErr" class="text-danger"></span>
		                        </div>
							</div>
						</div>
					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_site_setting_scripts_submit">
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

							<input type="hidden" name="module" value="homepage">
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

		const addMoreStories = (event) => {
			let totalStories = $("#stories-div").children().length;
			let newStories = (totalStories+1)-1;

			$("#stories-div").append(`
				<div id="story-${newStories}" class="row mb-6 border">   
					
					<a onclick="removeCustomerStories('${newStories}')" href="javascript:void(0)"><span class="ki-outline ki-trash remove-customer-stories"></span></a>

					<div class="col-lg-6">                        
						<label class="col-form-label fw-semibold fs-6 required">Name</label>
						<input type="text" name="name[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Name" value="">
						<span id="name_${newStories}Err" class="text-danger"></span>
					</div>
					<div class="col-lg-3">                        
						<label class="col-form-label fw-semibold fs-6 required">Section Image (519*394)</label>
						<div>
                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
								<div id="sectionImage${newStories}Display" class="image-input-wrapper w-125px h-125px" style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')">
								</div>
								
								<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change Section Image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#sectionImage${newStories}'})">
									<i class="ki-outline ki-pencil fs-7"></i>
								</label>

								<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel Section Image">
									<i class="ki-outline ki-cross fs-2"></i>                            
								</span>

								<span style="display:none" id="sectionImage${newStories}RemoveBtn" onclick="removeMedia({field: '#sectionImage${newStories}', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove Section Image" >
									<i class="ki-outline ki-cross fs-2"></i>                            
								</span>

								<input type="hidden" name="sectionImage[]" id="sectionImage${newStories}" value="">
							</div>
							<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
							<span id="sectionImage_${newStories}Err" class="text-danger"></span>
                        </div>
					</div>
					<div class="col-lg-12">                        
						<label class="col-form-label fw-semibold fs-6 required">Description</label>
						<textarea data-editor="true" data-height="200" rows="6" type="text" name="description[]" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description"></textarea>
						<span id="description_${newStories}Err" class="text-danger"></span>
					</div>
				</div>
			`);

			createCkeditor();

		}

		const removeCustomerStories = (id) => {

			swal.fire({
		        title: "Are you sure?",
		        text: "Would you like to delete this order",
		        icon: 'warning',
		        showCancelButton: true,
		        confirmButtonColor: '#DD6B55',
		        confirmButtonText: 'Yes, delete it!',
		        cancelButtonText: "No, cancel",
		    }).then((res => {
		        if (res.isConfirmed) {
		           let totalStories = $("#stories-div").children().length;
					if (totalStories > 1) {
						$("#story-"+id).remove();
					} else {
						toastr.error("Sorry, deleting all section is not possible.");
					}		             
		        }
		    }));
		}
	</script>

	<!--begin::Custom Javascript(used for this page only)-->
	<script src="{{ asset('public/backend') }}/js/admin/homepage.js?v={{ env('ASSET_VERSION') }}"></script>
	<!-- <script src="{{ asset('public/backend') }}/js/custom/account/settings/profile-details.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/account/settings/deactivate-account.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/pages/user-profile/general.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/utilities/modals/two-factor-authentication.js"></script> -->
	<!--end::Custom Javascript-->

@endsection