@extends('admin.vwAdminMaster')

@section('content')

<style type="text/css">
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
	
	#stories-div > div{
		position:relative;
	}

	#journey-div > div{
		position:relative;
	}

	#team-div > div{
		position:relative;
	}

	#addMoreJourneyBtn, #addMoreTeamBtn {
		display: inline-block;
		width: fit-content;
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

	.remove-customer-stories {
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

	#stories-div {
		justify-content: space-between;
	    display: grid;
	    grid-template-columns: 22.5% 22.5% 22.5% 22.5%;
	    gap: 2%;
	}

	.stories-inner-div {
		display: flex;
	    flex-direction: column;
	    justify-content: center;
	    align-items: center;
	}

	.stories-inner-sub-div {
		display: block;
	    text-align: center;
	    margin: 16px 0;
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
				<form id="kt_site_setting_general_details_form" class="form" action="{{ route('adminDoUpdateInvestorBanner') }}">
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
			<div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse" data-bs-target="#kt_account_settings_section4" aria-expanded="true" aria-controls="kt_site_setting_general_details">
				<div class="card-title m-0">
					<h3 class="fw-bold m-0">Financial Information</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_section4" class="collapse">				
				<form id="kt_about_section4_form" class="form" action="{{ route('adminDoUpdateInvestorFinancialInfo') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ isset($financialInfo->status) && $financialInfo->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ isset($financialInfo->status) && $financialInfo->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $financialInfo->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
							</div>

							<h2 class="mt-5 text-center">Standalone</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="standaloneStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($financialInfo->standalone->status) && $financialInfo->standalone->status == 1? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($financialInfo->standalone->status) && $financialInfo->standalone->status == 0? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="standaloneStatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="standaloneHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $financialInfo->standalone->heading ?? null }}">
									<span id="standaloneHeadingErr" class="text-danger"></span>
								</div>


								<!-- 1 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="standaloneTitle1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $financialInfo->standalone->title1 ?? null }}">
									<span id="standaloneTitle1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<input type="text" name="standaloneDescription1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $financialInfo->standalone->description1 ?? null }}">
									<span id="standaloneDescription1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="standaloneImage1Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->standalone->image1))
											        style="background-image: url('{{ getImg($financialInfo->standalone->image1) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#standaloneImage1'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->standalone->image1)? 'display:none':'' }}" id="standaloneImage1RemoveBtn" onclick="removeMedia({field: '#standaloneImage1', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="standaloneImage1" id="standaloneImage1" value="{{ $financialInfo->standalone->image1 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="standaloneImage1Err" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Hover Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="standaloneHoverImage1Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->standalone->hoverImage1))
											        style="background-image: url('{{ getImg($financialInfo->standalone->hoverImage1) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change hover image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#standaloneHoverImage1'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel hover image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->standalone->hoverImage1)? 'display:none':'' }}" id="standaloneHoverImage1RemoveBtn" onclick="removeMedia({field: '#standaloneHoverImage1', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove hover image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="standaloneHoverImage1" id="standaloneHoverImage1" value="{{ $financialInfo->standalone->hoverImage1 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="standaloneHoverImage1Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 2 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="standaloneTitle2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $financialInfo->standalone->title1 ?? null }}">
									<span id="standaloneTitle2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<input type="text" name="standaloneDescription2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $financialInfo->standalone->description1 ?? null }}">
									<span id="standaloneDescription2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="standaloneImage2Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->standalone->image2))
											        style="background-image: url('{{ getImg($financialInfo->standalone->image2) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#standaloneImage2'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($companyProfile->leadership->image2)? 'display:none':'' }}" id="standaloneImage2RemoveBtn" onclick="removeMedia({field: '#standaloneImage2', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="standaloneImage2" id="standaloneImage2" value="{{ $financialInfo->standalone->image2 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="standaloneImage2Err" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Hover Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="standaloneHoverImage2Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->standalone->hoverImage2))
											        style="background-image: url('{{ getImg($financialInfo->standalone->hoverImage2) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change hover image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#standaloneHoverImage2'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel hover image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($companyProfile->leadership->image2)? 'display:none':'' }}" id="standaloneHoverImage2RemoveBtn" onclick="removeMedia({field: '#standaloneHoverImage2', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove hover image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="standaloneHoverImage2" id="standaloneHoverImage2" value="{{ $financialInfo->standalone->hoverImage2 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="standaloneHoverImage2Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 3 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="standaloneTitle3" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $financialInfo->standalone->title3 ?? null }}">
									<span id="standaloneTitle3Err" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<input type="text" name="standaloneDescription3" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $financialInfo->standalone->description3 ?? null }}">
									<span id="standaloneDescription3Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="standaloneImage3Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->standalone->image3))
											        style="background-image: url('{{ getImg($financialInfo->standalone->image3) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#standaloneImage3'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->standalone->image3)? 'display:none':'' }}" id="standaloneImage3RemoveBtn" onclick="removeMedia({field: '#standaloneImage3', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="standaloneImage3" id="standaloneImage3" value="{{ $financialInfo->standalone->image3 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="standaloneImage3Err" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Hover Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="standaloneHoverImage3Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->standalone->hoverImage3))
											        style="background-image: url('{{ getImg($financialInfo->standalone->hoverImage3) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change hover image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#standaloneHoverImage3'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel hover image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->standalone->hoverImage3)? 'display:none':'' }}" id="standaloneHoverImage3RemoveBtn" onclick="removeMedia({field: '#standaloneHoverImage3', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove hover image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="standaloneHoverImage3" id="standaloneHoverImage3" value="{{ $financialInfo->standalone->hoverImage3 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="standaloneHoverImage3Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 4 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="standaloneTitle4" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $financialInfo->standalone->title4 ?? null }}">
									<span id="standaloneTitle4Err" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<input type="text" name="standaloneDescription4" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $financialInfo->standalone->description4 ?? null }}">
									<span id="standaloneDescription4Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="standaloneImage4Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->standalone->image4))
											        style="background-image: url('{{ getImg($financialInfo->standalone->image4) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#standaloneImage4'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->standalone->image4)? 'display:none':'' }}" id="standaloneImage4RemoveBtn" onclick="removeMedia({field: '#standaloneImage4', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="standaloneImage4" id="standaloneImage4" value="{{ $financialInfo->standalone->image4 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="standaloneImage4Err" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Hover Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="standaloneHoverImage4Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->standalone->hoverImage4))
											        style="background-image: url('{{ getImg($financialInfo->standalone->hoverImage4) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change hover image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#standaloneHoverImage4'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel hover image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->standalone->hoverImage4)? 'display:none':'' }}" id="standaloneHoverImage4RemoveBtn" onclick="removeMedia({field: '#standaloneHoverImage4', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove hover image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="standaloneHoverImage4" id="standaloneHoverImage4" value="{{ $financialInfo->standalone->hoverImage4 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="standaloneHoverImage4Err" class="text-danger"></span>
			                        </div>
								</div>

							</div>

							<h2 class="mt-5 text-center">Consolidated</h2>

							<div class="row section-row">

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Status</label>
									<select class="form-select mb-2" name="consolidatedStatus" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
	                                    <option value="">Select Status</option>
	                                    <option {{ isset($financialInfo->consolidated->status) && $financialInfo->consolidated->status == 1? 'selected':'' }} selected value="1">Active</option>
	                                    <option {{ isset($financialInfo->consolidated->status) && $financialInfo->consolidated->status == 0? 'selected':'' }} value="0">Inactive</option>
	                                </select>
	                                <span id="consolidatedStatusErr" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Heading</label>
									<input type="text" name="consolidatedHeading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $financialInfo->consolidated->heading ?? null }}">
									<span id="consolidatedHeadingErr" class="text-danger"></span>
								</div>


								<!-- 1 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="consolidatedTitle1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $financialInfo->consolidated->title1 ?? null }}">
									<span id="consolidatedTitle1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<input type="text" name="consolidatedDescription1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $financialInfo->consolidated->description1 ?? null }}">
									<span id="consolidatedDescription1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="consolidatedImage1Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->consolidated->image1))
											        style="background-image: url('{{ getImg($financialInfo->consolidated->image1) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#consolidatedImage1'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->consolidated->image1)? 'display:none':'' }}" id="consolidatedImage1RemoveBtn" onclick="removeMedia({field: '#consolidatedImage1', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="consolidatedImage1" id="consolidatedImage1" value="{{ $financialInfo->consolidated->image1 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="consolidatedImage1Err" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Hover Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="consolidatedHoverImage1Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->consolidated->hoverImage1))
											        style="background-image: url('{{ getImg($financialInfo->consolidated->hoverImage1) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change hover image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#consolidatedHoverImage1'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel hover image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->consolidated->hoverImage1)? 'display:none':'' }}" id="consolidatedHoverImage1RemoveBtn" onclick="removeMedia({field: '#consolidatedHoverImage1', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove hover image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="consolidatedHoverImage1" id="consolidatedHoverImage1" value="{{ $financialInfo->consolidated->hoverImage1 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="consolidatedHoverImage1Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 2 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="consolidatedTitle2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $financialInfo->consolidated->title2 ?? null }}">
									<span id="consolidatedTitle2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<input type="text" name="consolidatedDescription2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $financialInfo->consolidated->description2 ?? null }}">
									<span id="consolidatedDescription2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="consolidatedImage2Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->consolidated->image2))
											        style="background-image: url('{{ getImg($financialInfo->consolidated->image2) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#consolidatedImage2'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->consolidated->image2)? 'display:none':'' }}" id="consolidatedImage2RemoveBtn" onclick="removeMedia({field: '#consolidatedImage2', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="consolidatedImage2" id="consolidatedImage2" value="{{ $financialInfo->consolidated->image2 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="consolidatedImage2Err" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Hover Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="consolidatedHoverImage2Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->consolidated->hoverImage2))
											        style="background-image: url('{{ getImg($financialInfo->consolidated->hoverImage2) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change hover image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#consolidatedHoverImage2'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel hover image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->consolidated->hoverImage2)? 'display:none':'' }}" id="consolidatedHoverImage2RemoveBtn" onclick="removeMedia({field: '#consolidatedHoverImage2', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove hover image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="consolidatedHoverImage2" id="consolidatedHoverImage2" value="{{ $financialInfo->consolidated->hoverImage2 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="consolidatedHoverImage2Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 3 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="consolidatedTitle3" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $financialInfo->consolidated->title3 ?? null }}">
									<span id="consolidatedTitle3Err" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<input type="text" name="consolidatedDescription3" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $financialInfo->consolidated->description3 ?? null }}">
									<span id="consolidatedDescription3Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="consolidatedImage3Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->consolidated->image3))
											        style="background-image: url('{{ getImg($financialInfo->consolidated->image3) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#consolidatedImage3'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->consolidated->image3)? 'display:none':'' }}" id="consolidatedImage3RemoveBtn" onclick="removeMedia({field: '#consolidatedImage3', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="consolidatedImage3" id="consolidatedImage3" value="{{ $financialInfo->consolidated->image3 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="consolidatedImage3Err" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Hover Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="consolidatedHoverImage3Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->consolidated->hoverImage3))
											        style="background-image: url('{{ getImg($financialInfo->consolidated->hoverImage3) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change hover image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#consolidatedHoverImage3'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel hover image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->consolidated->hoverImage3)? 'display:none':'' }}" id="consolidatedHoverImage3RemoveBtn" onclick="removeMedia({field: '#consolidatedHoverImage3', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove hover image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="consolidatedHoverImage3" id="consolidatedHoverImage3" value="{{ $financialInfo->consolidated->hoverImage3 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="consolidatedHoverImage3Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 4 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="consolidatedTitle4" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $financialInfo->consolidated->title4 ?? null }}">
									<span id="consolidatedTitle4Err" class="text-danger"></span>
								</div>

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Description</label>
									<input type="text" name="consolidatedDescription4" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Description" value="{{ $financialInfo->consolidated->description4 ?? null }}">
									<span id="consolidatedDescription4Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="consolidatedImage4Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->consolidated->image4))
											        style="background-image: url('{{ getImg($financialInfo->consolidated->image4) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change feature image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#consolidatedImage4'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel feature image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->consolidated->image4)? 'display:none':'' }}" id="consolidatedImage4RemoveBtn" onclick="removeMedia({field: '#consolidatedImage4', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="consolidatedImage4" id="consolidatedImage4" value="{{ $financialInfo->consolidated->image4 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="consolidatedImage4Err" class="text-danger"></span>
			                        </div>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Hover Image (117*100)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="consolidatedHoverImage4Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($financialInfo->consolidated->hoverImage4))
											        style="background-image: url('{{ getImg($financialInfo->consolidated->hoverImage4) }}')"
											    @else
											    	style="background-image: url('{{ asset('public/backend/media/svg/avatars/blank.svg') }}')"
											    @endif>
											</div>
											
											<label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="modal" data-bs-target="#kt_app_engage_prebuilts_modal" title="Change hover image" onclick="loadMedia({addMediaBtn: true, multiple: false, mediaType: ['png', 'jpg', 'jpeg'], field: '#consolidatedHoverImage4'})">
												<i class="ki-outline ki-pencil fs-7"></i>
											</label>

											<span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Cancel hover image">
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<span style="{{ !isset($financialInfo->consolidated->hoverImage4)? 'display:none':'' }}" id="consolidatedHoverImage4RemoveBtn" onclick="removeMedia({field: '#consolidatedHoverImage4', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove hover image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="consolidatedHoverImage4" id="consolidatedHoverImage4" value="{{ $financialInfo->consolidated->hoverImage4 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="consolidatedHoverImage4Err" class="text-danger"></span>
			                        </div>
								</div>

							</div>
							
						</div>
					</div>

					<div class="d-flex justify-content-end py-6 px-9">
						<button type="submit" class="btn btn-primary" id="kt_about_section4_form_submit">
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
					<h3 class="fw-bold m-0">Insights</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_section5" class="collapse">				
				<form id="kt_about_section5_form" class="form" action="{{ route('adminDoUpdateInvestorInsight') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ isset($insights->status) && $insights->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ isset($insights->status) && $insights->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $insights->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
							</div>

							<h2 class="mt-5 text-center">Insight Section</h2>

							<div class="row section-row">

								<!-- 1 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="insightTitle1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $insights->insight->title1 ?? null }}">
									<span id="insightTitle1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Link</label>
									<input type="text" name="insightLink1" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Link" value="{{ $insights->insight->link1 ?? null }}">
									<span id="insightLink1Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (505*480)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="insightImage1Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($insights->insight->image1))
											        style="background-image: url('{{ getImg($insights->insight->image1) }}')"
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

											<span style="{{ !isset($insights->insight->image1)? 'display:none':'' }}" id="insightImage1RemoveBtn" onclick="removeMedia({field: '#insightImage1', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="insightImage1" id="insightImage1" value="{{ $insights->insight->image1 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="insightImage1Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 2 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="insightTitle2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $insights->insight->title2 ?? null }}">
									<span id="insightTitle2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Link</label>
									<input type="text" name="insightLink2" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Link" value="{{ $insights->insight->link2 ?? null }}">
									<span id="insightLink2Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (505*480)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="insightImage2Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($insights->insight->image2))
											        style="background-image: url('{{ getImg($insights->insight->image2) }}')"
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

											<span style="{{ !isset($insights->insight->image2)? 'display:none':'' }}" id="insightImage2RemoveBtn" onclick="removeMedia({field: '#insightImage2', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="insightImage2" id="insightImage2" value="{{ $insights->insight->image2 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="insightImage2Err" class="text-danger"></span>
			                        </div>
								</div>

								<!-- 3 -->

								<div class="col-lg-4">                        
									<label class="col-form-label fw-semibold fs-6 required">Title</label>
									<input type="text" name="insightTitle3" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Title" value="{{ $insights->insight->title3 ?? null }}">
									<span id="insightTitle3Err" class="text-danger"></span>
								</div>

								<div class="col-lg-6">                        
									<label class="col-form-label fw-semibold fs-6 required">Link</label>
									<input type="text" name="insightLink3" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Link" value="{{ $insights->insight->link3 ?? null }}">
									<span id="insightLink3Err" class="text-danger"></span>
								</div>

								<div class="col-lg-2">                        
									<label class="col-form-label fw-semibold fs-6 required">Image (505*480)</label>
									<div>
			                        	<div class="image-input image-input-outline" data-kt-image-input="true" style="background-image: url('../public/backend/media/svg/avatars/blank.svg')">
											<div id="insightImage3Display" class="image-input-wrapper w-125px h-125px"
											    @if(isset($insights->insight->image3))
											        style="background-image: url('{{ getImg($insights->insight->image3) }}')"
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

											<span style="{{ !isset($insights->insight->image3)? 'display:none':'' }}" id="insightImage3RemoveBtn" onclick="removeMedia({field: '#insightImage3', multiple: false})" class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Remove feature image" >
												<i class="ki-outline ki-cross fs-2"></i>                            
											</span>

											<input type="hidden" name="insightImage3" id="insightImage3" value="{{ $insights->insight->image3 ?? null }}">
										</div>
										<div class="form-text">Allowed file types:  png, jpg, jpeg.</div>
										<span id="insightImage3Err" class="text-danger"></span>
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
					<h3 class="fw-bold m-0">Governance</h3>
				</div>
			</div>
			
			<div id="kt_account_settings_section6" class="collapse">				
				<form id="kt_about_section6_form" class="form" action="{{ route('adminDoUpdateInvestorGovernance') }}">
					<div class="card-body border-top p-9">

						<div class="row mb-6">
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Status</label>
								<select class="form-select mb-2" name="status" data-control="select2" data-hide-search="true" data-placeholder="Select Status">
                                    <option value="">Select Status</option>
                                    <option {{ isset($governance->status) && $governance->status == 1? 'selected':'' }} selected value="1">Active</option>
                                    <option {{ isset($governance->status) && $governance->status == 0? 'selected':'' }} value="0">Inactive</option>
                                </select>
                                <span id="statusErr" class="text-danger"></span>
							</div>
							<div class="col-lg-6">                        
								<label class="col-form-label fw-semibold fs-6 required">Heading</label>
								<input type="text" name="heading" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" placeholder="Heading" value="{{ $governance->heading ?? null }}">
								<span id="headingErr" class="text-danger"></span>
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

							<input type="hidden" name="module" value="investorPage">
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
	</script>

	<!--begin::Custom Javascript(used for this page only)-->
	<script src="{{ asset('public/backend') }}/js/admin/investorPage.js?v={{ env('ASSET_VERSION') }}"></script>
	<!-- <script src="{{ asset('public/backend') }}/js/custom/account/settings/profile-details.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/account/settings/deactivate-account.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/pages/user-profile/general.js"></script>
	<script src="{{ asset('public/backend') }}/js/custom/utilities/modals/two-factor-authentication.js"></script> -->
	<!--end::Custom Javascript-->

@endsection